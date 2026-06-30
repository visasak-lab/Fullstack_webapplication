@extends('admin.layouts.app')
@section('title','Categories')
@section('page-title','Categories')
@section('breadcrumb','Catalog › Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">All Categories</div>
        <div class="text-muted" style="font-size:.8rem;margin-top:.2rem">{{ $categories->total() }} total categories</div>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Category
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
                       placeholder="Search categories…" />
            </div>
            <button class="btn btn-sm btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-danger">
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
                    <th style="width:50px">#</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th style="width:110px">Products</th>
                    <th style="width:110px">Status</th>
                    <th style="width:130px">Created</th>
                    <th style="width:110px">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($categories as $cat)
            <tr>
                <td class="text-muted">{{ $cat->id }}</td>
                <td>
                    <span class="fw-600" style="font-weight:600">{{ $cat->name }}</span>
                </td>
                <td class="text-muted" style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $cat->description ?? '—' }}
                </td>
                <td>
                    <span class="count-badge">{{ $cat->products_count }}</span>
                </td>
                <td>
                    <span class="status-badge badge-{{ $cat->status }}">{{ ucfirst($cat->status) }}</span>
                </td>
                <td class="text-muted">{{ $cat->created_at->format('M d, Y') }}</td>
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
                                   href="{{ route('admin.categories.edit',$cat) }}">
                                    <i class="bi bi-pencil text-primary"></i> Edit
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.categories.destroy',$cat) }}"
                                      onsubmit="return confirm('Delete category "{{ $cat->name }}"?')">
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
                    <i class="bi bi-folder2-open" style="font-size:2rem;color:#d1d5db"></i>
                    <div class="text-muted mt-2">No categories found</div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
    <div class="card-footer">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
