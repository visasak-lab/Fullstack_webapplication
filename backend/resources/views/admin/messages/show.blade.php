@extends('admin.layouts.app')
@section('title','Message #'.$message->id)
@section('page-title','Message Details')
@section('breadcrumb','View message from '.$message->name)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Message #{{ $message->id }}</span>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-secondary">Back to Messages</a>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label">From</label>
                    <div class="fw-bold">{{ $message->name }}</div>
                    <div class="text-muted">{{ $message->email }}</div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Subject</label>
                    <div class="fw-semibold">{{ $message->subject }}</div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Message</label>
                    <div class="p-3 bg-light rounded" style="white-space: pre-wrap;">{{ $message->message }}</div>
                </div>
                
                <div class="text-muted small">
                    <strong>Sent:</strong> {{ $message->created_at->format('F d, Y \a\t g:i A') }}
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Message Info</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Status:</span>
                    @if($message->is_read)
                        <span class="badge badge-completed">Read</span>
                    @else
                        <span class="badge badge-pending">Unread</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Message ID:</span>
                    <span class="fw-bold">#{{ $message->id }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Received:</span>
                    <span>{{ $message->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
