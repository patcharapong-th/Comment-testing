<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function create(Request $request)
    {

        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'error' => 'Unauthenticated.'
            ], 401);
        }

        $request->validate([
            'product_id' => 'required',
            'comment'    => 'required',
        ]);

        $comment = Comment::create([
            'user_id'    => $user->id,
            'product_id' => $request->product_id,
            'comment'    => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment created successfully.',
            'data' => [
                'id' => $comment->id,
                'user_id' => $comment->user_id,
                'product_id' => $comment->product_id,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->toDateTimeString(),
            ]
        ], 201);
    }
}
