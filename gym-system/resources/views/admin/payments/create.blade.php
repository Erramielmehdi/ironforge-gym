@extends('layouts.admin')
@section('title', 'Record Payment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color: #ccc; font-size:.85rem; font-family:Inter; margin:0;">Record a new payment transaction.</p>
    <a href="{{ route('admin.payments.index') }}" class="btn" style="background:var(--dark5); border:1px solid var(--border); color:#ccc; border-radius:6px;">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-header"><i class="bi bi-cash-coin me-2" style="color:var(--red);"></i> Payment Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.payments.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Member *</label>
                            <select name="member_id" class="form-select-dark w-100" required>
                                <option value="">Select member…</option>
                                @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ request('member_id') == $member->id || old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->email }})
                                </option>
                                @endforeach
                            </select>
                            @error('member_id')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount (MAD) *</label>
                            <input type="number" name="amount" class="form-control-dark w-100" placeholder="0.00" step="0.01" min="0" value="{{ old('amount') }}" required>
                            @error('amount')<div style="color:var(--red); font-size:.8rem; margin-top:4px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control-dark w-100" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method *</label>
                            <select name="payment_method" class="form-select-dark w-100" required>
                                <option value="cash"          {{ old('payment_method') === 'cash'          ? 'selected' : '' }}>Cash</option>
                                <option value="card"          {{ old('payment_method') === 'card'          ? 'selected' : '' }}>Card</option>
                                <option value="bank transfer" {{ old('payment_method') === 'bank transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="online"        {{ old('payment_method') === 'online'        ? 'selected' : '' }}>Online</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select-dark w-100" required>
                                <option value="paid"    {{ old('status') === 'paid'    ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed"  {{ old('status') === 'failed'  ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Reference Number</label>
                            <input type="text" name="reference_number" class="form-control-dark w-100" placeholder="TXN-12345 (optional)" value="{{ old('reference_number') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control-dark w-100" rows="3" placeholder="Optional notes about this payment…">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-red w-100" style="font-family:'Bebas Neue',cursive; font-size:1.1rem; letter-spacing:2px; padding:14px;">
                                <i class="bi bi-save me-2"></i> Record Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


