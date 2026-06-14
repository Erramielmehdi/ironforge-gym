<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('member', 'subscription.membershipPlan');

        if ($search = $request->get('search')) {
            $query->whereHas('member', fn($q) => $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $payments     = $query->latest()->paginate(15)->withQueryString();
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $pending      = Payment::where('status', 'pending')->count();

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'pending'));
    }

    public function create()
    {
        $members = Member::with('activeSubscription')->get();
        return view('admin.payments.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'        => 'required|exists:members,id',
            'amount'           => 'required|numeric|min:0',
            'status'           => 'required|in:paid,pending,failed',
            'payment_method'   => 'required|string',
            'payment_date'     => 'required|date',
            'reference_number' => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        Payment::create($validated);

        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded!');
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate(['status' => 'required|in:paid,pending,failed']);
        $payment->update(['status' => $request->status]);

        return back()->with('success', 'Payment status updated!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted.');
    }
}
