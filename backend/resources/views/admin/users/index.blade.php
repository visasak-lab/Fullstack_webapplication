@extends('admin.layouts.app')
@section('page-title','Customers')
@section('breadcrumb','Commerce › Customers')
@section('content')
<div class="page-header"><h1>All Customers</h1></div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Orders</th><th>Joined</th></tr></thead>
            <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:.6rem">
                        <div style="width:32px;height:32px;border-radius:50%;background:#e94560;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0">
                            {{ strtoupper(substr($user->name,0,1)) }}
                        </div>
                        <strong>{{ $user->name }}</strong>
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->orders()->count() }}</td>
                <td>{{ $user->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem">No customers yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-body">{{ $users->links() }}</div>
    @endif
</div>
@endsection
