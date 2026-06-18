<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentReaction;
use Illuminate\Http\Request;

class CommentReactionController extends Controller
{
    public function store(Request $request, Comment $comment)
    {
        $request->validate([
            'is_like' => 'required|boolean',
        ]);

        $existing = CommentReaction::where('user_id', auth()->id())
            ->where('comment_id', $comment->id)
            ->first();

        if ($existing) {
            if ($existing->is_like == $request->is_like) {
                $existing->delete();
            } else {
                $existing->update(['is_like' => $request->is_like]);
            }
        } else {
            CommentReaction::create([
                'user_id' => auth()->id(),
                'comment_id' => $comment->id,
                'is_like' => $request->is_like,
            ]);
        }

        return response()->json([
            'likes' => $comment->fresh()->likes_count,
            'dislikes' => $comment->fresh()->dislikes_count,
            'user_reaction' => $comment->fresh()->user_reaction,
        ]);
    }
}