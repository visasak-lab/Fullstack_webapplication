@extends('admin.layouts.app')
@section('title','Order #'.$order->id)
@section('page-title','Order #'.$order->id)
@section('breadcrumb','Commerce › Orders › #'.$order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">Order #{{ $order->id }}</div>
        <div class="text-muted" style="font-size:.8rem;margin-top:.2rem">
            Placed on {{ $order->created_at->format('M d, Y · H:i') }}
        </div>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-3">

    {{-- LEFT: items --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bag me-2"></i> Order Items
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width:120px">Unit Price</th>
                            <th style="width:80px">Qty</th>
                            <th style="width:120px" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td style="font-weight:500">
                            {{ $item->product->name ?? '<span class="text-muted">Deleted product</span>' }}
                        </td>
                        <td>${{ number_format($item->unit_price,2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-end" style="font-weight:700">
                            ${{ number_format($item->unit_price * $item->quantity,2) }}
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8faf9">
                            <td colspan="3" class="text-end" style="font-weight:700;color:#1b4332">Total</td>
                            <td class="text-end" style="font-weight:800;font-size:1rem;color:#1b4332">
                                ${{ number_format($order->total_amount,2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT: customer + status --}}
    <div class="col-lg-4 d-flex flex-column gap-3">

        {{-- Customer info --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-person me-2"></i> Customer</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar" style="width:42px;height:42px;font-size:.95rem;border-radius:11px">
                        {{ strtoupper(substr($order->user->name,0,1)) }}
                    </div>
                    <div>
                        <div style="font-weight:700">{{ $order->user->name }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $order->user->email }}</div>
                    </div>
                </div>
                <div class="divider mb-2"></div>
                <div class="text-muted" style="font-size:.78rem">
                    <i class="bi bi-calendar3 me-1"></i> Member since {{ $order->user->created_at->format('M Y') }}
                </div>
            </div>
        </div>

        {{-- Status update --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-repeat me-2"></i> Update Status</div>
            <div class="card-body">
                <div class="mb-3 d-flex align-items-center gap-2">
                    <span class="text-muted" style="font-size:.82rem">Current:</span>
                    <span class="status-badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
                <form method="POST" action="{{ route('admin.orders.updateStatus',$order) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            @foreach(['pending','processing','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status===$s?'selected':'' }}>
                                {{ ucfirst($s) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Save Status
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
