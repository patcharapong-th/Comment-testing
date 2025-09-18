<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function create(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login');
        }

        $request->validate([
            'name'    => 'required',
            'description'    => 'required',
            'price'    => 'required',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Product created successfully!');
    }

    public function list()
    {
        $products = Product::with(['user', 'comments.user'])->get();

        return view('home', compact('products'));
    }
}
