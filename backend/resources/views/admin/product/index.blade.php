@extends('admin.layouts.app')
@section('title','Products')
@section('page-title','Products')
@section('breadcrumb','Catalog › Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">All Products</div>
        <div class="text-muted" style="font-size:.8rem;margin-top:.2rem">{{ $products->total() }} total products</div>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

<div class="card">
    {{-- Search --}}
    <div class="search-row">
        <form method="GET" class="d-flex align-items-center gap-2 w-100">
            <div class="search-input-wrap flex-grow-1" style="max-width:320px">
                <i class="bi bi-search" style="font-size:.85rem"></i>
                <input name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm"
                       placeholder="Search products…" />
            </div>
            <button class="btn btn-sm btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-x"></i> Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:64px">Image</th>
                    <th>Product</th>
                    <th style="width:130px">Category</th>
                    <th style="width:100px">Price</th>
                    <th style="width:80px">Stock</th>
                    <th style="width:110px">Status</th>
                    <th style="width:130px">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $p)
            <tr>
                <td>
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}"
                         class="avatar-img" style="width:44px;height:44px" />
                </td>
                <td>
                    <div style="font-weight:600;color:#1a1a2e">{{ $p->name }}</div>
                    @if($p->description)
                    <div class="text-muted" style="font-size:.75rem;max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $p->description }}
                    </div>
                    @endif
                </td>
                <td>
                    <span style="background:#f1f5f9;color:#475569;padding:.25rem .6rem;border-radius:6px;font-size:.78rem;font-weight:500">
                        {{ $p->category?->name ?? '—' }}
                    </span>
                </td>
                <td style="font-weight:600">${{ number_format($p->price,2) }}</td>
                <td>
                    <span class="{{ $p->stock > 10 ? 'stock-ok' : ($p->stock > 0 ? 'stock-low' : 'stock-zero') }}">
                        {{ $p->stock }}
                    </span>
                </td>
                <td>
                    <span class="status-badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                </td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-icon btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                style="border-radius:8px;width:32px;height:32px;padding:0">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:140px;border-radius:10px;border:1px solid #e5eae8">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2"
                                   href="{{ route('admin.products.edit',$p) }}">
                                    <i class="bi bi-pencil text-primary"></i> Edit
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.products.destroy',$p) }}"
                                      onsubmit="return confirm('Delete "{{ $p->name }}"?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="bi bi-box-seam" style="font-size:2rem;color:#d1d5db"></i>
                    <div class="text-muted mt-2">No products found</div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
    <div class="card-footer">{{ $products->links() }}</div>
    @endif
</div>
@endsection
