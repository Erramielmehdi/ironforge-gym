@extends('layouts.admin')
@section('title', 'Membership Plans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Manage your gym's membership plans and pricing.</p>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-red"><i class="bi bi-plus-lg me-2"></i> Create Plan</a>
</div>

<div class="row g-4">
    @forelse($plans as $plan)
    <div class="col-lg-4 col-md-6">
        <div class="card-dark h-100" style="position:relative; overflow:hidden;">
            <div style="position:absolute; top:0; left:0; right:0; height:3px; background:{{ $plan->is_active ? 'var(--red)' : '#333' }};"></div>
            <div class="card-body" style="padding:28px;">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div style="font-family:'Bebas Neue',cursive; font-size:1.6rem; color:#fff; letter-spacing:1px;">{{ $plan->name }}</div>
                        <div style="font-size:.72rem; color: #ccc; letter-spacing:2px; text-transform:uppercase;">{{ $plan->duration_days }} days</div>
                    </div>
                    @if($plan->is_active)
                        <span class="badge-active">Active</span>
                    @else
                        <span class="badge-expired">Inactive</span>
                    @endif
                </div>

                <div style="color:var(--red); line-height:1; margin-bottom:8px;">
                    <span style="font-family:'Bebas Neue',cursive; font-size:3rem;">{{ number_format($plan->price, 2) }}</span>
                    <span style="font-family:'Bebas Neue',cursive; font-size:1.3rem;"> MAD</span>
                </div>

                <p style="color: #ddd; font-size:.85rem; font-family:Inter; margin-bottom:16px; line-height:1.5;">{{ $plan->description }}</p>

                @if($plan->features)
                <ul class="list-unstyled mb-16" style="margin-bottom:16px;">
                    @foreach($plan->features as $feature)
                    <li style="display:flex; align-items:center; gap:8px; padding:4px 0; color:#ccc; font-size:.82rem;">
                        <i class="bi bi-check-circle-fill" style="color:var(--red); font-size:.7rem;"></i> {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                @endif

                <div style="border-top:1px solid var(--border); padding-top:16px; margin-top:auto;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="color: #ccc; font-size:.78rem;">Total Subscribers</span>
                        <span style="color:#fff; font-weight:700;">{{ $plan->subscriptions_count }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-sm btn-outline-red flex-fill" style="font-size:.8rem;">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:rgba(156,163,175,.1); color:var(--red); border:1px solid rgba(156,163,175,.2); border-radius:6px; padding:5px 12px; font-size:.8rem;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card-dark">
            <div class="card-body" style="text-align:center; padding:60px; color: #ccc;">
                <i class="bi bi-tag" style="font-size:2.5rem; display:block; margin-bottom:16px;"></i>
                No plans yet. <a href="{{ route('admin.plans.create') }}" style="color:var(--red);">Create your first plan</a>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection


