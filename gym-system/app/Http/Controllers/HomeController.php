<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::where('is_active', true)->get();
        return view('home.index', compact('plans'));
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Your message has been sent! We\'ll get back to you soon.');
    }
}
