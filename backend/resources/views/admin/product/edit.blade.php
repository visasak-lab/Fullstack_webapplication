@extends('admin.layouts.app')
@section('title','Edit Product')
@section('page-title','Edit Product')
@section('breadcrumb','Products › Edit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-bold">Edit: {{ $product->name }}</h5>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    <strong><i class="bi bi-exclamation-triangle me-1"></i> Please fix the following errors:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">Product Information</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name',$product->name) }}" required />
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description',$product->description) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Price ($) <span class="text-danger">*</span></label>
                            <input name="price" type="number" step="0.01" min="0"
                                   class="form-control" value="{{ old('price',$product->price) }}" required />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                            <input name="stock" type="number" min="0"
                                   class="form-control" value="{{ old('stock',$product->stock) }}" required />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Category & Status</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id)==$cat->id?'selected':'' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"   {{ old('status', $product->status)=='active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $product->status)=='inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Product Image</div>
                <div class="card-body">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" class="rounded mb-2 w-100"
                             style="max-height:150px;object-fit:cover" alt="Current image" />
                        <p class="text-muted small">Upload new image to replace</p>
                    @endif
                    <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                           class="form-control" onchange="previewImage(this)" />
                    <small class="text-muted">JPG, PNG, WebP · Max 5MB</small>
                    <img id="imagePreview" src="" alt="" class="mt-2 rounded d-none" style="max-width:100%;max-height:120px;object-fit:cover" />
                </div>
            </div>

            <button type="submit" class="btn btn-danger w-100">Update Product</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('d-none'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
