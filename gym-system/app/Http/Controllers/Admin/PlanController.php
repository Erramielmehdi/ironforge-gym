<?php
// app/Http/Controllers/Admin/PlanController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::withCount('subscriptions')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features'      => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $features = null;
        if (! empty($validated['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }

        MembershipPlan::create([
            'name'          => $validated['name'],
            'slug'          => Str::slug($validated['name']),
            'description'   => $validated['description'],
            'price'         => $validated['price'],
            'duration_days' => $validated['duration_days'],
            'features'      => $features ? array_values($features) : null,
            'is_active'     => $request->has('is_active'),
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created!');
    }

    public function edit(MembershipPlan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, MembershipPlan $plan)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features'      => 'nullable|string',
        ]);

        $features = null;
        if (! empty($validated['features'])) {
            $features = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }

        $plan->update([
            'name'          => $validated['name'],
            'slug'          => Str::slug($validated['name']),
            'description'   => $validated['description'],
            'price'         => $validated['price'],
            'duration_days' => $validated['duration_days'],
            'features'      => $features ? array_values($features) : null,
            'is_active'     => $request->has('is_active'),
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated!');
    }

    public function destroy(MembershipPlan $plan)
    {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted.');
    }
}
