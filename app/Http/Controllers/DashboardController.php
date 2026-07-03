<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\IsoControl;
use App\Models\Policy;
use App\Models\Risk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalControls = IsoControl::count();
        $applicable = IsoControl::where('status', '!=', 'not_applicable')->count();
        $implemented = IsoControl::where('status', 'implemented')->count();
        $inProgress = IsoControl::where('status', 'in_progress')->count();
        $notStarted = IsoControl::where('status', 'not_started')->count();

        $complianceScore = $applicable > 0 ? round($implemented / $applicable * 100, 1) : 0;

        // Readiness = implemented + half credit for in-progress controls.
        $readiness = $applicable > 0
            ? (int) round(($implemented + $inProgress * 0.5) / $applicable * 100)
            : 0;

        $themeProgress = [];
        foreach (IsoControl::THEMES as $key => $label) {
            $themeTotal = IsoControl::where('theme', $key)->where('status', '!=', 'not_applicable')->count();
            $themeDone = IsoControl::where('theme', $key)->where('status', 'implemented')->count();
            $themeProgress[$key] = [
                'label' => $label,
                'total' => $themeTotal,
                'done' => $themeDone,
                'pct' => $themeTotal > 0 ? (int) round($themeDone / $themeTotal * 100) : 0,
            ];
        }

        $policies = Policy::orderBy('code')->get();
        $policyTotal = max(1, $policies->count());
        $policyCoverage = $policies->count() > 0
            ? (int) round($policies->where('status', 'active')->count() / $policyTotal * 100)
            : 0;
        $policyMix = [
            'active' => round($policies->where('status', 'active')->count() / $policyTotal * 100, 1),
            'draft' => round($policies->where('status', 'draft')->count() / $policyTotal * 100, 1),
        ];
        $policyMix['review'] = max(0, 100 - $policyMix['active'] - $policyMix['draft']);

        $openRisks = Risk::whereIn('status', ['open', 'mitigating'])->count();
        $criticalRisks = Risk::where('severity', 'critical')->whereIn('status', ['open', 'mitigating'])->count();

        $checklist = [
            ['label' => 'Define ISMS scope & policy', 'done' => $policies->where('status', 'active')->isNotEmpty()],
            ['label' => 'Complete the risk assessment', 'done' => Risk::count() > 0],
            ['label' => 'Implement Annex A controls', 'done' => $complianceScore >= 100],
            ['label' => 'Run security awareness training', 'done' => IsoControl::where('code', '6.3')->where('status', 'implemented')->exists()],
            ['label' => 'Review audit logs', 'done' => Activity::count() > 25],
            ['label' => 'Conduct internal audit', 'done' => false],
            ['label' => 'Schedule certification audit', 'done' => false],
        ];

        return view('dashboard', [
            'complianceScore' => $complianceScore,
            'readiness' => $readiness,
            'totalControls' => $totalControls,
            'applicable' => $applicable,
            'implemented' => $implemented,
            'inProgress' => $inProgress,
            'notStarted' => $notStarted,
            'themeProgress' => $themeProgress,
            'policies' => $policies->take(4),
            'policyCoverage' => $policyCoverage,
            'policyMix' => $policyMix,
            'openRisks' => $openRisks,
            'criticalRisks' => $criticalRisks,
            'activities' => Activity::latest()->take(7)->get(),
            'checklist' => $checklist,
        ]);
    }
}
