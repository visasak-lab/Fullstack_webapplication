@extends('admin.layouts.app')
@section('title','Customers')
@section('page-title','Customers')
@section('breadcrumb','Commerce › Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">All Customers</div>
        <div class="text-muted" style="font-size:.8rem;margin-top:.2rem">{{ $users->total() }} registered customers</div>
    </div>
</div>

<div class="card">
    {{-- Search --}}
    <div class="search-row">
        <form method="GET" class="d-flex align-items-center gap-2 w-100">
            <div class="search-input-wrap flex-grow-1" style="max-width:320px">
                <i class="bi bi-search" style="font-size:.85rem"></i>
                <input name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm"
                       placeholder="Search by name or email…" />
            </div>
            <button class="btn btn-sm btn-outline-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-danger">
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
                    <th>Customer</th>
                    <th>Email</th>
                    <th style="width:100px">Orders</th>
                    <th style="width:130px">Joined</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
            <tr>
                <td class="text-muted">{{ $user->id }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" class="avatar-img" alt="{{ $user->name }}" style="width:34px;height:34px" />
                        @else
                            <div class="avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
                        @endif
                        <span style="font-weight:600">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="text-muted">{{ $user->email }}</td>
                <td>
                    <span class="count-badge">{{ $user->orders_count }}</span>
                </td>
                <td class="text-muted">{{ $user->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5">
                    <i class="bi bi-people" style="font-size:2rem;color:#d1d5db"></i>
                    <div class="text-muted mt-2">No customers yet</div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-footer">{{ $users->links() }}</div>
    @endif
</div>
@endsection
