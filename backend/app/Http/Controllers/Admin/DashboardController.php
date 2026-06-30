<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts  = Product::count();
        $totalOrders    = Order::count();
        $totalRevenue   = Order::where('status', 'completed')->sum('total_amount');

        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')->pluck('count', 'status');

        // Orders per day for last 30 days
        $last30 = collect(range(29, 0))->map(function ($i) {
            $date = Carbon::today()->subDays($i);
            return [
                'date'  => $date->format('M d'),
                'count' => Order::whereDate('created_at', $date)->count(),
            ];
        });

        return view('admin.dashboard', compact(
            'totalCustomers', 'totalProducts', 'totalOrders',
            'totalRevenue', 'ordersByStatus', 'last30'
        ));
    }
}
