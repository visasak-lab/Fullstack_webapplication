@extends('admin.layouts.app')
@section('title','Edit Category')
@section('page-title','Edit Category')
@section('breadcrumb','Categories › Edit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-bold">Edit: {{ $category->name }}</h5>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>
<div class="card shadow-sm" style="max-width:600px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update',$category) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                <input name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name',$category->name) }}" required />
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description',$category->description) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status',$category->status)=='active'?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status',$category->status)=='inactive'?'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
