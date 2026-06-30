@extends('admin.layouts.app')
@section('page-title','Categories')
@section('breadcrumb','Catalog › Categories')
@section('content')
<div class="page-header">
    <h1>Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-accent">+ New Category</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Name</th><th>Products</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td><strong>{{ $cat->name }}</strong></td>
                <td>{{ $cat->products_count }}</td>
                <td>{{ $cat->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="actions-row">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem">No categories yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="card-body">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
