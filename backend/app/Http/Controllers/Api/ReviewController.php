<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index($id)
    {
        $product = Product::findOrFail($id);
        $reviews = $product->reviews()->with('user:id,name')->latest()->paginate(15);
        return response()->json(['data' => $reviews, 'message' => 'OK', 'status' => true]);
    }

    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($id);

        if ($product->reviews()->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['data' => null, 'message' => 'Already reviewed.', 'status' => false], 409);
        }

        $review = $product->reviews()->create([
            'user_id' => $request->user()->id,
            'rating'  => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return response()->json(['data' => $review, 'message' => 'Review submitted', 'status' => true], 201);
    }
}
