<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\PaymentConfirmation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (auth()->user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
            }

            return redirect()->route('member.dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function showRegister()
    {
        $plans = MembershipPlan::where('is_active', true)->orderBy('price')->get();
        return view('auth.register', compact('plans'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'email'              => ['required', 'email', 'unique:users,email', 'unique:members,email'],
            'phone'              => ['required', 'string', 'max:20'],
            'age'                => ['required', 'integer', 'min:12', 'max:100'],
            'gender'             => ['required', 'in:male,female,other'],
            'weight'             => ['nullable', 'numeric', 'min:20', 'max:300'],
            'height'             => ['nullable', 'numeric', 'min:50', 'max:250'],
            'password'           => ['required', 'min:8', 'confirmed'],
            'membership_plan_id' => ['required', 'exists:membership_plans,id'],
            'profile_photo'      => ['nullable', 'image', 'max:2048'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'member',
        ]);

        $photoPath = null;
        if (isset($validated['profile_photo'])) {
            $photoPath = request()->file('profile_photo')->store('profile-photos', 'public');
        }

        $member = Member::create([
            'user_id'       => $user->id,
            'full_name'     => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'age'           => $validated['age'],
            'gender'        => $validated['gender'],
            'weight'        => $validated['weight'] ?? null,
            'height'        => $validated['height'] ?? null,
            'profile_photo' => $photoPath,
        ]);

        $plan      = MembershipPlan::findOrFail($validated['membership_plan_id']);
        $startDate = now()->toDateString();
        $endDate   = now()->addDays($plan->duration_days)->toDateString();

        $subscription = Subscription::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'status'             => 'active',
        ]);

        $payment = Payment::create([
            'member_id'       => $member->id,
            'subscription_id' => $subscription->id,
            'amount'          => $plan->price,
            'status'          => 'pending',
            'payment_method'  => 'cash',
            'payment_date'    => $startDate,
        ]);

        Auth::login($user);

        try {
            Mail::to($member->email)->send(new PaymentConfirmation($member, $payment));
        } catch (\Exception) {}

        return redirect()->route('member.dashboard')
            ->with('success', "Welcome to IronForge, {$member->full_name}! Your {$plan->name} membership is now active.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
