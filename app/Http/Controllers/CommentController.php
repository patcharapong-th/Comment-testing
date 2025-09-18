<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function create(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login');
        }

        $request->validate([
            'product_id' => 'required',
            'comment'    => 'required',
        ]);

        $comment = Comment::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'comment'    => $request->comment,
        ]);

        return redirect()->back()->with('success', 'เขียนรีวิวสำเร็จ');
    }
}
