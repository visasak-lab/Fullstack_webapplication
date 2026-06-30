@extends('admin.layouts.app')
@section('title','Orders')
@section('page-title','Orders')
@section('breadcrumb','Commerce › Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">All Orders</div>
        <div class="text-muted" style="font-size:.8rem;margin-top:.2rem">{{ $orders->total() }} total orders</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:80px">Order</th>
                    <th>Customer</th>
                    <th style="width:110px">Total</th>
                    <th style="width:130px">Status</th>
                    <th style="width:130px">Date</th>
                    <th style="width:90px">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
            <tr>
                <td>
                    <span style="font-weight:700;color:#2d6a4f">#{{ $order->id }}</span>
                </td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar">{{ strtoupper(substr($order->user->name,0,1)) }}</div>
                        <div>
                            <div style="font-weight:600">{{ $order->user->name }}</div>
                            <div class="text-muted" style="font-size:.76rem">{{ $order->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-weight:700">${{ number_format($order->total_amount,2) }}</td>
                <td>
                    <span class="status-badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td class="text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show',$order) }}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i> View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="bi bi-receipt" style="font-size:2rem;color:#d1d5db"></i>
                    <div class="text-muted mt-2">No orders yet</div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="card-footer">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
