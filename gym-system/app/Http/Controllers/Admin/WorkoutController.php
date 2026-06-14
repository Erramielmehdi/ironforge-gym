<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index()
    {
        $workouts = WorkoutPlan::withCount('members')->get();
        return view('admin.workouts.index', compact('workouts'));
    }

    public function create()
    {
        return view('admin.workouts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'level'          => 'required|in:beginner,intermediate,advanced',
            'description'    => 'nullable|string',
            'duration_weeks' => 'required|integer|min:1|max:52',
        ]);

        $schedule = [];
        $days     = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            if ($request->filled("schedule_{$day}")) {
                $schedule[$day] = $request->input("schedule_{$day}");
            }
        }

        WorkoutPlan::create([
            ...$validated,
            'schedule'  => ! empty($schedule) ? $schedule : null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.workouts.index')->with('success', 'Workout plan created!');
    }

    public function show(WorkoutPlan $workout)
    {
        $workout->load('members');
        $availableMembers = Member::whereDoesntHave('workoutPlans', fn($q) => $q->where('workout_plan_id', $workout->id))->get();
        return view('admin.workouts.show', compact('workout', 'availableMembers'));
    }

    public function edit(WorkoutPlan $workout)
    {
        return view('admin.workouts.edit', compact('workout'));
    }

    public function update(Request $request, WorkoutPlan $workout)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'level'          => 'required|in:beginner,intermediate,advanced',
            'description'    => 'nullable|string',
            'duration_weeks' => 'required|integer|min:1|max:52',
        ]);

        $schedule = [];
        $days     = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            if ($request->filled("schedule_{$day}")) {
                $schedule[$day] = $request->input("schedule_{$day}");
            }
        }

        $workout->update([
            ...$validated,
            'schedule'  => ! empty($schedule) ? $schedule : null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.workouts.index')->with('success', 'Workout plan updated!');
    }

    public function destroy(WorkoutPlan $workout)
    {
        $workout->delete();
        return redirect()->route('admin.workouts.index')->with('success', 'Workout plan deleted.');
    }

    public function assignMember(Request $request, WorkoutPlan $workout)
    {
        $request->validate(['member_id' => 'required|exists:members,id']);
        $member = Member::findOrFail($request->member_id);

        $member->workoutPlans()->syncWithoutDetaching([$workout->id => [
            'assigned_date' => now()->toDateString(),
            'end_date'      => now()->addWeeks($workout->duration_weeks)->toDateString(),
        ]]);

        return back()->with('success', "Assigned {$member->full_name} to this workout plan.");
    }
}
