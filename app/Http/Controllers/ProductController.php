<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::with(['user', 'comments.user'])->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function create(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'error' => 'Unauthenticated.'
            ], 401);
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
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully!',
            'data' => $product,
        ], 201);
    }

    public function update(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'error' => 'Unauthenticated.'
            ], 401);
        }

        $product = Product::where('user_id', $user->id)->first();

        $request->validate([
            'name'    => '',
            'description'    => '',
            'price'    => '',
        ]);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product update successfully!',
            'data' => $product,
        ], 201);
    }

    public function delete(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json([
                'error' => 'Unauthenticated.'
            ], 401);
        }

        $product = Product::where('user_id', $user->id)->first();

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product delete successfully!',
        ], 201);
    }
}
