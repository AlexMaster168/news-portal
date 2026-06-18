<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Reaction;
use Illuminate\Http\Request;

class ReactionController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'is_like' => 'required|boolean',
        ]);

        $existing = Reaction::where('user_id', auth()->id())
            ->where('article_id', $article->id)
            ->first();

        if ($existing) {
            if ($existing->is_like == $request->is_like) {
                $existing->delete();
            } else {
                $existing->update(['is_like' => $request->is_like]);
            }
        } else {
            Reaction::create([
                'user_id' => auth()->id(),
                'article_id' => $article->id,
                'is_like' => $request->is_like,
            ]);
        }

        return response()->json([
            'likes' => $article->fresh()->likes_count,
            'dislikes' => $article->fresh()->dislikes_count,
            'user_reaction' => $article->fresh()->user_reaction,
        ]);
    }
}