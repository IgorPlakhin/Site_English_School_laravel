<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\TestAttempt;
use Illuminate\Http\Request;
use App\Models\TestQuestion; 

class TestController extends Controller
{
    public function start(string $slug)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $test = Test::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $questions = $test->questions()->with('options')->get();

        // создаём попытку и запоминаем её в сессии
        $attempt = TestAttempt::create([
            'test_id'         => $test->id,
            'user_id'         => auth()->id(),
            'total_questions' => $questions->count(),
        ]);
        session(['attempt_id' => $attempt->id]);

        return view('tests.show', compact('test', 'questions'));
    }

    public function submit(Request $request, string $slug)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $attempt = TestAttempt::where('id', session('attempt_id'))
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $test = $attempt->test;
        $questions = $test->questions()->with('options')->get();
        $answers = $request->input('answers', []);

        $correct = 0;
        foreach ($questions as $q) {
            if ($this->isAnswerCorrect($q, $answers[$q->id] ?? null)) {
                $correct++;
            }
        }

        $total = $questions->count();
        $attempt->update([
            'correct_answers'   => $correct,
            'incorrect_answers' => $total - $correct,
            'score_percent'     => $total ? round($correct / $total * 100, 2) : 0,
            'final_level'       => null, // уровень появится с режимом leveled
            'finished_at'       => now(),
        ]);

        session()->forget('attempt_id');

        return view('tests.result', [
            'test'    => $test,
            'attempt' => $attempt,
            'correct' => $correct,
            'total'   => $total,
        ]);
    }

    private function isAnswerCorrect(TestQuestion $q, $given): bool
    {
        if ($q->type === 'radio') {
            $opt = $q->options->firstWhere('id', (int) $given);
            return $opt !== null && $opt->is_correct;
        }

        if ($q->type === 'checkbox') {
            $given = collect((array) $given)->map(fn ($v) => (int) $v)->sort()->values();
            $right = $q->options->where('is_correct', true)
                ->pluck('id')->sort()->values();
            return $given->all() === $right->all();
        }

        // text: сравниваем ответ с эталоном (все is_correct-варианты = допустимые ответы)
        $given = trim(mb_strtolower((string) $given));
        return $q->options->where('is_correct', true)
            ->contains(fn ($o) => mb_strtolower(trim($o->body)) === $given);
    }
}
