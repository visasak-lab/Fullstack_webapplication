@extends('admin.layouts.app')
@section('page-title','Edit Category')
@section('breadcrumb','Categories › Edit')
@section('content')
<div class="page-header">
    <h1>Edit Category</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">← Back</a>
</div>
<div class="card" style="max-width:500px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Category Name *</label>
                <input name="name" class="form-control" value="{{ old('name', $category->name) }}" required />
                @error('name')<p style="color:#dc2626;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
            </div>
            <div style="display:flex;gap:.75rem">
                <button type="submit" class="btn btn-accent">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
