<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment
     */
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'name' => 'required_without:user_id|string|max:100',
            'email' => 'required_without:user_id|email|max:100',
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $comment = $article->comments()->create([
            'user_id' => Auth::id(),
            'name' => $validated['name'] ?? Auth::user()?->name,
            'email' => $validated['email'] ?? Auth::user()?->email,
            'content' => $validated['content'],
            'parent_id' => $validated['parent_id'] ?? null,
            'is_approved' => false, // Requires admin approval
        ]);

        return back()->with('success', 'Komentar Anda telah dikirim dan menunggu persetujuan admin.');
    }
}
