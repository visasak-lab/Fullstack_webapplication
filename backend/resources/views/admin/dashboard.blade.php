@extends('admin.layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('breadcrumb','Welcome back, '.auth()->user()->name)

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#d8f3dc"><i class="bi bi-people text-success fs-5"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($totalCustomers) }}</div>
                    <div class="text-muted small">Total Customers</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#d1fae5"><i class="bi bi-box-seam text-success fs-5"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($totalProducts) }}</div>
                    <div class="text-muted small">Total Products</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e8f5e9"><i class="bi bi-receipt text-success fs-5"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ number_format($totalOrders) }}</div>
                    <div class="text-muted small">Total Orders</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f1f8e9"><i class="bi bi-currency-dollar text-success fs-5"></i></div>
                <div>
                    <div class="fw-bold fs-4">${{ number_format($totalRevenue,2) }}</div>
                    <div class="text-muted small">Revenue (Completed)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Orders chart --}}
    <div class="col-xl-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Orders — Last 30 Days</div>
            <div class="card-body">
                <div class="d-flex align-items-flex-end gap-1" style="height:100px;align-items:flex-end">
                    @php $max = $last30->max('count') ?: 1; @endphp
                    @foreach($last30 as $day)
                        <div class="flex-fill d-flex flex-column align-items-center">
                            <div class="rounded-top w-100"
                                 style="background:#52b788;height:{{ max(2,($day['count']/$max)*90) }}px"
                                 title="{{ $day['date'] }}: {{ $day['count'] }} orders"></div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">{{ $last30->first()['date'] }}</small>
                    <small class="text-muted">Today</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Orders by status --}}
    <div class="col-xl-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Orders by Status</div>
            <div class="card-body">
                @foreach(['pending','processing','completed','cancelled'] as $s)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="badge badge-{{ $s }} px-2 py-1">{{ ucfirst($s) }}</span>
                    <strong>{{ $ordersByStatus[$s] ?? 0 }}</strong>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Recent orders --}}
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Recent Orders</span>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
            @foreach(\App\Models\Order::with('user')->latest()->take(8)->get() as $order)
            <tr>
                <td><strong>#{{ $order->id }}</strong></td>
                <td>{{ $order->user->name }}</td>
                <td>${{ number_format($order->total_amount,2) }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
                <td><a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
