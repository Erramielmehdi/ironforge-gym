<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $member = auth()->user()->member;

        if (! $member) {
            return redirect()->route('member.dashboard');
        }

        return view('member.profile.edit', compact('member'));
    }

    public function update(Request $request)
    {
        $member = auth()->user()->member;

        $validated = $request->validate([
            'full_name'     => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'string', 'max:20'],
            'age'           => ['required', 'integer', 'min:12', 'max:100'],
            'weight'        => ['nullable', 'numeric', 'min:20', 'max:300'],
            'height'        => ['nullable', 'numeric', 'min:50', 'max:250'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($member->profile_photo) {
                Storage::disk('public')->delete($member->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $member->update($validated);

        // Keep user name in sync
        auth()->user()->update(['name' => $validated['full_name']]);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required'],
            'password'              => ['required', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully!');
    }
}
