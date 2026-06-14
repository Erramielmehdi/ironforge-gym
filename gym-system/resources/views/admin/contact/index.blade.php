@extends('layouts.admin')
@section('title', 'Contact Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">
        {{ $unreadCount }} unread message{{ $unreadCount !== 1 ? 's' : '' }}
    </p>
</div>

<div class="card-dark">
    <div class="card-header"><i class="bi bi-envelope me-2" style="color:var(--red);"></i> Contact Messages</div>
    <div class="card-body p-0">
        @forelse($messages as $msg)
        <div style="padding:20px 24px; border-bottom:1px solid var(--border); {{ $msg->is_read ? '' : 'background:rgba(156,163,175,.04);' }}">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div style="flex:1; min-width:0;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        @if(!$msg->is_read)
                            <span style="width:7px; height:7px; background:var(--red); border-radius:50%; flex-shrink:0;"></span>
                        @endif
                        <span style="font-weight:600; color:#ddd; font-size:.95rem;">{{ $msg->name }}</span>
                        <span style="color: #ccc; font-size:.8rem; font-family:Inter;">{{ $msg->email }}</span>
                        <span style="color: #ccc; font-size:.75rem; font-family:Inter; margin-left:auto;">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    @if($msg->subject)
                    <div style="font-weight:600; color:#ddd; font-size:.85rem; margin-bottom:6px;">{{ $msg->subject }}</div>
                    @endif
                    <div style="color: #ddd; font-size:.85rem; font-family:Inter; line-height:1.6;">{{ $msg->message }}</div>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    @if(!$msg->is_read)
                    <form method="POST" action="{{ route('admin.contact.read', $msg) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-red" style="font-size:.75rem; padding:4px 10px;" title="Mark as read">
                            <i class="bi bi-check2"></i>
                        </button>
                    </form>
                    @endif
                    <a href="mailto:{{ $msg->email }}" class="btn btn-sm" style="background:rgba(33,150,243,.1); color:#64b5f6; border:1px solid rgba(33,150,243,.2); font-size:.75rem; padding:4px 12px; border-radius:4px; text-decoration:none; display:inline-flex; align-items:center; gap:5px;">
                        <i class="bi bi-reply"></i> Reply
                    </a>
                    <form method="POST" action="{{ route('admin.contact.destroy', $msg) }}" style="margin:0;" onsubmit="return confirm('Delete this message?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,.1); color:#ef4444; border:1px solid rgba(239,68,68,.2); font-size:.75rem; padding:4px 12px; border-radius:4px; display:inline-flex; align-items:center; gap:5px;">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div style="text-align:center; padding:60px; color: #ccc;">
            <i class="bi bi-envelope-open" style="font-size:2.5rem; display:block; margin-bottom:16px;"></i>
            No messages yet.
        </div>
        @endforelse
    </div>
</div>

@if($messages->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $messages->links() }}
</div>
@endif
@endsection


