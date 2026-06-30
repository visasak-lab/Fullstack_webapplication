<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->where('status', 'active')->get();
        return response()->json(['data' => $categories, 'message' => 'OK', 'status' => true]);
    }
}
