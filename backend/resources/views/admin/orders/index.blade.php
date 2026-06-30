@extends('admin.layouts.app')
@section('page-title','Orders')
@section('breadcrumb','Commerce › Orders')
@section('content')
<div class="page-header"><h1>All Orders</h1></div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong>#{{ $order->id }}</strong></td>
                <td>{{ $order->user->name }}<br><small style="color:#94a3b8">{{ $order->user->email }}</small></td>
                <td>${{ number_format($order->total_amount, 2) }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:2rem">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="card-body">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
