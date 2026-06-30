@extends('admin.layouts.app')
@section('title','Messages')
@section('page-title','Messages')
@section('breadcrumb','View customer messages')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Contact Messages</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
            @forelse($messages as $message)
            <tr class="{{ !$message->is_read ? 'table-active' : '' }}">
                <td><strong>#{{ $message->id }}</strong></td>
                <td>{{ $message->name }}</td>
                <td>{{ $message->email }}</td>
                <td>{{ $message->subject }}</td>
                <td>
                    @if($message->is_read)
                        <span class="badge badge-completed">Read</span>
                    @else
                        <span class="badge badge-pending">Unread</span>
                    @endif
                </td>
                <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                <td><a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">No messages yet</td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
