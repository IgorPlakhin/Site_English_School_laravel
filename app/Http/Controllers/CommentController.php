<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentRating;
use App\Models\DailyWord;
use App\Support\WordApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private const ADMIN_NAME = 'Игорь';

    public function index()
    {
        // Гарантируем, что слово на сегодня есть в базе
        WordApi::getWordOfTheDay();

        $daily = DailyWord::with('word')->where('day', today())->first();
        $word  = $daily?->word;

        $comments = collect();
        if ($word) {
            $comments = Comment::with(['user', 'rating'])
                ->where('word_id', $word->id)
                ->where('is_deleted', false)
                ->latest()
                ->get();
        }

        return view('pages.comments', [
            'word'     => $word,
            'comments' => $comments,
            'isAdmin'  => Auth::user()?->name === self::ADMIN_NAME,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'comment_text' => 'required|string|max:1000',
        ]);

        $daily = DailyWord::where('day', today())->first();
        abort_unless($daily, 404, 'Слово дня ещё не выбрано');

        Comment::create([
            'word_id' => $daily->word_id,
            'user_id' => Auth::id(),
            'body'    => trim($data['comment_text']),
        ]);

        return back();
    }

    public function rate(Request $request, Comment $comment)
    {
        abort_unless(Auth::user()?->name === self::ADMIN_NAME, 403);

        $data = $request->validate(['rating' => 'required|integer|between:1,5']);

        CommentRating::updateOrCreate(
            ['comment_id' => $comment->id],
            ['admin_id' => Auth::id(), 'rating' => $data['rating']]
        );

        return response()->json([
            'success' => true,
            'rating'  => (int) $data['rating'],
        ]);
    }

    public function clear()
    {
        abort_unless(Auth::user()?->name === self::ADMIN_NAME, 403);

        $daily = DailyWord::where('day', today())->first();
        if ($daily) {
            Comment::where('word_id', $daily->word_id)->update(['is_deleted' => true]);
        }

        return back();
    }
}
