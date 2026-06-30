<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'reviews'])
            ->where('status', 'active');

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(fn($q) => $q->where('name', 'like', $term)
                ->orWhere('description', 'like', $term));
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->paginate(15);

        $products->getCollection()->transform(function ($p) {
            $p->primary_image_url = $p->primary_image_url;
            $p->average_rating    = round($p->reviews->avg('rating'), 1);
            return $p;
        });

        return response()->json(['data' => $products, 'message' => 'OK', 'status' => true]);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'reviews.user'])
            ->where('status', 'active')
            ->findOrFail($id);

        $product->primary_image_url = $product->primary_image_url;
        $product->average_rating    = round($product->reviews->avg('rating'), 1);

        return response()->json(['data' => $product, 'message' => 'OK', 'status' => true]);
    }
}
