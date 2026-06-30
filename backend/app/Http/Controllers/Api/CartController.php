<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getOrCreateCart($user)
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function index(Request $request)
    {
        $cart  = $this->getOrCreateCart($request->user());
        $items = $cart->items()->with('product.category')->get()->map(function ($item) {
            $item->subtotal                   = $item->quantity * $item->product->price;
            $item->product->primary_image_url = $item->product->primary_image_url;
            return $item;
        });
        $total = $items->sum('subtotal');
        return response()->json(['data' => ['items' => $items, 'cart_total' => number_format($total, 2, '.', '')], 'message' => 'OK', 'status' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|exists:products,id', 'quantity' => 'required|integer|min:1']);
        $cart = $this->getOrCreateCart($request->user());
        $product = Product::findOrFail($data['product_id']);

        $item = $cart->items()->where('product_id', $product->id)->first();
        if ($item) {
            $newQty = $item->quantity + $data['quantity'];
            if ($newQty > $product->stock) {
                return response()->json(['data' => null, 'message' => 'Insufficient stock.', 'status' => false], 422);
            }
            $item->update(['quantity' => $newQty]);
        } else {
            if ($data['quantity'] > $product->stock) {
                return response()->json(['data' => null, 'message' => 'Insufficient stock.', 'status' => false], 422);
            }
            $item = $cart->items()->create(['product_id' => $product->id, 'quantity' => $data['quantity']]);
        }

        return response()->json(['data' => $item, 'message' => 'Added to cart', 'status' => true], 201);
    }

    public function update(Request $request, $cartItemId)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = $this->getOrCreateCart($request->user());
        $item = $cart->items()->findOrFail($cartItemId);

        if ($data['quantity'] > $item->product->stock) {
            return response()->json(['data' => null, 'message' => 'Insufficient stock.', 'status' => false], 422);
        }
        $item->update(['quantity' => $data['quantity']]);
        return response()->json(['data' => $item, 'message' => 'Updated', 'status' => true]);
    }

    public function destroy(Request $request, $cartItemId)
    {
        $cart = $this->getOrCreateCart($request->user());
        $cart->items()->findOrFail($cartItemId)->delete();
        return response()->json(['data' => null, 'message' => 'Removed', 'status' => true]);
    }
}
