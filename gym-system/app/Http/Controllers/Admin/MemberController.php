<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('activeSubscription.membershipPlan');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($filter = $request->get('status')) {
            if ($filter === 'active') {
                $query->whereHas('subscriptions', fn($q) => $q->where('status', 'active'));
            } elseif ($filter === 'expired') {
                $query->whereDoesntHave('subscriptions', fn($q) => $q->where('status', 'active'));
            }
        }

        $members = $query->latest()->paginate(10)->withQueryString();
        $plans   = MembershipPlan::where('is_active', true)->get();

        return view('admin.members.index', compact('members', 'plans'));
    }

    public function create()
    {
        $plans = MembershipPlan::where('is_active', true)->get();

        return view('admin.members.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'          => 'required|string|max:255',
            'email'              => 'required|email|unique:members',
            'phone'              => 'required|string|max:20',
            'age'                => 'required|integer|min:12|max:100',
            'gender'             => 'required|in:male,female,other',
            'weight'             => 'nullable|numeric|min:20|max:300',
            'height'             => 'nullable|numeric|min:50|max:250',
            'notes'              => 'nullable|string',
            'profile_photo'      => 'nullable|image|max:2048',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'start_date'         => 'required|date',
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $member = Member::create([
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'age'           => $validated['age'],
            'gender'        => $validated['gender'],
            'weight'        => $validated['weight'] ?? null,
            'height'        => $validated['height'] ?? null,
            'notes'         => $validated['notes'] ?? null,
            'profile_photo' => $photoPath,
        ]);

        $plan      = MembershipPlan::findOrFail($validated['membership_plan_id']);
        $startDate = $validated['start_date'];
        $endDate   = date('Y-m-d', strtotime($startDate . ' + ' . $plan->duration_days . ' days'));

        $subscription = Subscription::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'status'             => 'active',
        ]);

        Payment::create([
            'member_id'       => $member->id,
            'subscription_id' => $subscription->id,
            'amount'          => $plan->price,
            'status'          => 'pending',
            'payment_method'  => 'cash',
            'payment_date'    => $startDate,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', "Member {$member->full_name} added successfully!");
    }

    public function show(Member $member)
    {
        $member->load(['subscriptions.membershipPlan', 'payments']);

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $plans = MembershipPlan::where('is_active', true)->get();

        return view('admin.members.edit', compact('member', 'plans'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => "required|email|unique:members,email,{$member->id}",
            'phone'     => 'required|string|max:20',
            'age'       => 'required|integer|min:12|max:100',
            'gender'    => 'required|in:male,female,other',
            'weight'        => 'nullable|numeric|min:20|max:300',
            'height'        => 'nullable|numeric|min:50|max:250',
            'notes'         => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($member->profile_photo) {
                Storage::disk('public')->delete($member->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $member->update($validated);

        return redirect()->route('admin.members.show', $member)
            ->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
    {
        $name = $member->full_name;
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', "{$name} has been removed.");
    }
}
