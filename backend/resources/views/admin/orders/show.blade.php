@extends('admin.layouts.app')
@section('page-title','Order #'.$order->id)
@section('breadcrumb','Orders › #'.$order->id)
@section('content')
<div class="page-header">
    <h1>Order #{{ $order->id }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">← Back</a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start">
    <div class="card">
        <div class="card-header"><span class="card-title">Order Items</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Product</th><th>Unit Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted product' }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td><strong>${{ number_format($item->unit_price * $item->quantity, 2) }}</strong></td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:700;border-top:2px solid #e2e8f0;padding-top:.75rem">Total</td>
                    <td style="font-weight:800;border-top:2px solid #e2e8f0;padding-top:.75rem">${{ number_format($order->total_amount, 2) }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:1.25rem">
        <div class="card">
            <div class="card-header"><span class="card-title">Customer</span></div>
            <div class="card-body">
                <p><strong>{{ $order->user->name }}</strong></p>
                <p style="color:#94a3b8;font-size:.85rem">{{ $order->user->email }}</p>
                <p style="color:#94a3b8;font-size:.82rem;margin-top:.5rem">Joined {{ $order->user->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Update Status</span></div>
            <div class="card-body">
                <p style="margin-bottom:.75rem">Current: <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></p>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <select name="status" class="form-control">
                            @foreach(['pending','processing','completed','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
