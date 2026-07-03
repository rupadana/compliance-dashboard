<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Risk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RiskController extends Controller
{
    public function index(Request $request)
    {
        $risks = Risk::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('severity'), fn ($q) => $q->where('severity', $request->severity))
            ->orderByRaw("CASE severity WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->get();

        return view('risks.index', ['risks' => $risks]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'severity' => ['required', Rule::in(array_keys(Risk::SEVERITIES))],
            'likelihood' => ['required', 'integer', 'between:1,5'],
            'impact' => ['required', 'integer', 'between:1,5'],
            'owner' => ['nullable', 'string', 'max:255'],
            'control_code' => ['nullable', 'string', 'max:10'],
        ]);

        $risk = Risk::create($validated + ['status' => 'open']);

        Activity::log('Risk registered', $risk->title, 'open');

        return redirect()->route('risks.index')->with('status', 'Risk registered.');
    }

    public function update(Request $request, Risk $risk)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Risk::STATUSES))],
        ]);

        $risk->update($validated);

        Activity::log('Risk updated', $risk->title, $risk->status === 'closed' ? 'completed' : 'open');

        return back()->with('status', 'Risk updated.');
    }
}
