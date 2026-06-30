<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    private function getOrCreate($user)
    {
        return Wishlist::firstOrCreate(['user_id' => $user->id]);
    }

    public function index(Request $request)
    {
        $wishlist = $this->getOrCreate($request->user());
        $items = $wishlist->items()->with('product.category')->get()->map(function ($wi) {
            $p = $wi->product;
            $p->primary_image_url = $p->primary_image_url;
            return $p;
        });
        return response()->json(['data' => $items, 'message' => 'OK', 'status' => true]);
    }

    public function store(Request $request, $productId)
    {
        Product::findOrFail($productId);
        $wishlist = $this->getOrCreate($request->user());

        if ($wishlist->items()->where('product_id', $productId)->exists()) {
            return response()->json(['data' => null, 'message' => 'Already in wishlist.', 'status' => false], 409);
        }
        $wishlist->items()->create(['product_id' => $productId]);
        return response()->json(['data' => null, 'message' => 'Added to wishlist', 'status' => true], 201);
    }

    public function destroy(Request $request, $productId)
    {
        $wishlist = $this->getOrCreate($request->user());
        $item = $wishlist->items()->where('product_id', $productId)->first();
        if (!$item) {
            return response()->json(['data' => null, 'message' => 'Not found in wishlist.', 'status' => false], 404);
        }
        $item->delete();
        return response()->json(['data' => null, 'message' => 'Removed', 'status' => true]);
    }
}
