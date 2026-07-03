<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PolicyController extends Controller
{
    public function index()
    {
        return view('policies.index', [
            'policies' => Policy::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:policies'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Policy::STATUSES))],
            'owner' => ['nullable', 'string', 'max:255'],
            'review_due_at' => ['nullable', 'date'],
        ]);

        $policy = Policy::create($validated);

        Activity::log('Policy created', "{$policy->name} ({$policy->code})", 'completed');

        return redirect()->route('policies.index')->with('status', "Policy {$policy->code} created.");
    }

    public function update(Request $request, Policy $policy)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Policy::STATUSES))],
        ]);

        $policy->update($validated);

        Activity::log('Policy updated', "{$policy->name} ({$policy->code})", 'completed');

        return back()->with('status', "Policy {$policy->code} updated.");
    }

    public function destroy(Policy $policy)
    {
        $policy->delete();

        Activity::log('Policy removed', "{$policy->name} ({$policy->code})", 'attention');

        return back()->with('status', "Policy {$policy->code} removed.");
    }
}
