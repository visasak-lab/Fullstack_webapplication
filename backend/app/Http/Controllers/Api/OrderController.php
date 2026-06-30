<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(15);
        return response()->json(['data' => $orders, 'message' => 'OK', 'status' => true]);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with(['items.product'])->findOrFail($id);
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['data' => null, 'message' => 'Forbidden.', 'status' => false], 403);
        }
        return response()->json(['data' => $order, 'message' => 'OK', 'status' => true]);
    }

    public function checkout(Request $request)
    {
        $user = $request->user();
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['data' => null, 'message' => 'Cart is empty.', 'status' => false], 422);
        }

        // Validate stock
        $outOfStock = [];
        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock) {
                $outOfStock[] = $item->product->name;
            }
        }
        if (!empty($outOfStock)) {
            return response()->json(['data' => null, 'message' => 'Insufficient stock: ' . implode(', ', $outOfStock), 'status' => false], 422);
        }

        $order = DB::transaction(function () use ($user, $cart) {
            $total = 0;
            $order = Order::create(['user_id' => $user->id, 'total_amount' => 0, 'status' => 'pending']);

            foreach ($cart->items as $item) {
                $price = $item->product->price;
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'unit_price' => $price,
                ]);
                $total += $price * $item->quantity;
                $item->product->decrement('stock', $item->quantity);
            }

            $order->update(['total_amount' => $total]);
            $cart->items()->delete();
            $cart->delete();
            return $order->load('items.product');
        });

        return response()->json(['data' => $order, 'message' => 'Order placed', 'status' => true], 201);
    }
}
