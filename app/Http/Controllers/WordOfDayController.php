<?php
// app/Http/Controllers/WordOfDayController.php
namespace App\Http\Controllers;

use App\Models\{Comment, CommentRating, WordOfDay};
use Illuminate\Http\Request;

class WordOfDayController extends Controller
{
    private function isIgor(): bool
    {
        return auth()->check() && auth()->user()->name === 'Игорь';
    }

    public function index()
    {
        $wotd = WordOfDay::whereDate('api_date', today())->first();

        $comments = $wotd
            ? $wotd->comments()->with('user.rating')->latest()->get()
            : collect();

        return view('pages.comments', ['wotd' => $wotd, 'comments' => $comments]);
    }

    public function saveWord(Request $request)
    {
        abort_unless($this->isIgor(), 403, 'Слово дня выбирает только Игорь');

        $data = $request->validate([
            'word_text'       => 'required|string|max:100',
            'word_definition' => 'nullable|string|max:1000',
            'word_example'    => 'nullable|string|max:1000',
        ]);

        WordOfDay::updateOrCreate(
            ['api_date' => today()],
            [
                'word'       => $data['word_text'],
                'definition' => $data['word_definition'] ?: null,
                'example'    => $data['word_example'] ?: null,
                'source'     => 'manual',
            ]
        );

        return redirect()->route('word.day', ['#comments']);
    }

    public function addComment(Request $request)
    {
        $wotd = WordOfDay::whereDate('api_date', today())->first();
        abort_unless((bool) $wotd, 400, 'Игорь ещё не выбрал слово дня');
        abort_unless(auth()->check(), 403, 'Войдите, чтобы писать комментарии');

        $data = $request->validate(['comment_text' => 'required|string|max:1000']);

        Comment::create([
            'word_id' => $wotd->id,
            'user_id' => auth()->id(),
            'body'    => $data['comment_text'],
        ]);

        return redirect()->route('word.day', ['#comments']);
    }

    public function clear(WordOfDay $word)
    {
        abort_unless($this->isIgor(), 403, 'Недостаточно прав');
        $word->comments()->delete();

        return redirect()->route('word.day', ['#comments']);
    }

    public function rate(Request $request)
    {
        if (!$this->isIgor()) {
            return response()->json(['success' => false, 'error' => 'Оценки ставит только Игорь']);
        }

        $data = $request->validate([
            'comment_id' => 'required|integer|exists:comments,id',
            'rating'     => 'required|integer|min:1|max:5',
        ]);

        CommentRating::updateOrCreate(
            ['comment_id' => $data['comment_id']],
            ['admin_id' => auth()->id(), 'rating' => $data['rating']]
        );

        return response()->json(['success' => true, 'rating' => (int) $data['rating']]);
    }
}
