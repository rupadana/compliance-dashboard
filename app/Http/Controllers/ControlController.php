<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\IsoControl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ControlController extends Controller
{
    public function index(Request $request)
    {
        $controls = IsoControl::query()
            ->when($request->filled('theme'), fn ($q) => $q->where('theme', $request->theme))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('code', 'like', '%'.$request->q.'%');
            }))
            ->orderByRaw('CAST(SUBSTR(code, 1, INSTR(code, ".") - 1) AS INTEGER)')
            ->orderByRaw('CAST(SUBSTR(code, INSTR(code, ".") + 1) AS INTEGER)')
            ->paginate(20)
            ->withQueryString();

        return view('controls.index', ['controls' => $controls]);
    }

    public function update(Request $request, IsoControl $control)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(IsoControl::STATUSES))],
        ]);

        $control->update($validated);

        Activity::log('Control updated', "A.{$control->code} {$control->name}", 'completed');

        return back()->with('status', "Control A.{$control->code} updated.");
    }
}
