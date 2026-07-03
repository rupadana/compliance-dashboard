@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Welcome + quick actions --}}
    <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-white">Welcome Back, {{ explode(' ', auth()->user()->name)[0] }}</h1>
            <p class="mt-1 text-neutral-400">Your ISO 27001 control room — monitoring controls, risks, and compliance</p>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium text-neutral-300">Quick Action</p>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('controls.index') }}" class="btn-ghost">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    New Control
                </a>
                <a href="{{ route('policies.index') }}" class="btn-ghost">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    Review Policy
                </a>
                <a href="{{ route('risks.index') }}" class="btn-ghost">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    View Risks
                </a>
                <a href="{{ route('activities.index') }}" class="btn-primary">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 10.5 3v7.5h9.75L13.5 21v-7.5H3.75Z"/></svg>
                    Run Audit Check
                </a>
            </div>
        </div>
    </div>

    {{-- Stat cards + readiness forecast --}}
    <div class="mt-6 grid gap-4 xl:grid-cols-5">
        <div class="grid gap-4 sm:grid-cols-2 xl:col-span-3">
            <div class="card">
                <div class="flex items-start justify-between">
                    <p class="text-neutral-300">Compliance Score</p>
                    <span class="text-neutral-600">···</span>
                </div>
                <p class="mt-5 text-4xl font-semibold text-white">{{ $complianceScore }}%</p>
                <p class="mt-4 text-sm text-neutral-500">
                    <span class="badge bg-emerald-500/10 text-emerald-400">↗ +2.4%</span>
                    Compare from last month
                </p>
            </div>
            <div class="card">
                <div class="flex items-start justify-between">
                    <p class="text-neutral-300">Open Risks</p>
                    <span class="text-neutral-600">···</span>
                </div>
                <p class="mt-5 text-4xl font-semibold text-white">{{ $openRisks }}</p>
                <p class="mt-4 text-sm text-neutral-500">
                    <span class="badge bg-red-500/10 text-red-400">⚠ {{ $criticalRisks }} critical</span>
                    Needs attention
                </p>
            </div>
            <div class="card">
                <div class="flex items-start justify-between">
                    <p class="text-neutral-300">Controls Implemented</p>
                    <span class="text-neutral-600">···</span>
                </div>
                <p class="mt-5 text-4xl font-semibold text-white">{{ $implemented }}<span class="text-2xl text-neutral-500">/{{ $applicable }}</span></p>
                <p class="mt-4 text-sm text-neutral-500">
                    <span class="badge bg-emerald-500/10 text-emerald-400">↗ {{ $inProgress }}</span>
                    Controls in progress
                </p>
            </div>
            <div class="card">
                <div class="flex items-start justify-between">
                    <p class="text-neutral-300">Not Started</p>
                    <span class="text-neutral-600">···</span>
                </div>
                <p class="mt-5 text-4xl font-semibold text-white">{{ $notStarted }}</p>
                <p class="mt-4 text-sm text-neutral-500">
                    <span class="badge bg-amber-500/10 text-amber-400">→ Annex A</span>
                    Controls awaiting kickoff
                </p>
            </div>
        </div>

        @php
            $segTotal = max(1, $implemented + $inProgress + $notStarted);
            $pctImplemented = (int) round($implemented / $segTotal * 100);
            $pctInProgress = (int) round($inProgress / $segTotal * 100);
            $pctNotStarted = max(0, 100 - $pctImplemented - $pctInProgress);
        @endphp
        <div class="card xl:col-span-2">
            <p class="text-lg font-medium text-white">Certification Readiness</p>
            <p class="mt-3 text-5xl font-semibold text-white">{{ $readiness }}%</p>
            <p class="mt-2 text-sm text-neutral-500">
                <span class="badge bg-emerald-500/10 text-emerald-400">↗ +{{ $inProgress }}</span>
                Controls projected to land in next 30 days
            </p>

            <div class="mt-6 flex justify-between text-sm font-medium text-neutral-300">
                <span>{{ $pctImplemented }}%</span>
                <span>{{ $pctInProgress }}%</span>
                <span>{{ $pctNotStarted }}%</span>
            </div>
            <div class="mt-2 flex h-7 items-stretch gap-1.5">
                <div class="flex gap-1" style="width: {{ $pctImplemented }}%">
                    @for ($i = 0; $i < max(1, (int) round($pctImplemented / 4)); $i++)
                        <div class="flex-1 rounded bg-emerald-400"></div>
                    @endfor
                </div>
                <div class="rounded-md bg-amber-500" style="width: {{ $pctInProgress }}%"></div>
                <div class="flex gap-[3px]" style="width: {{ $pctNotStarted }}%">
                    @for ($i = 0; $i < max(1, (int) round($pctNotStarted / 1.5)); $i++)
                        <div class="flex-1 rounded-full bg-sky-400/80"></div>
                    @endfor
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-4 text-sm text-neutral-400">
                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-400"></span> Implemented</span>
                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-amber-500"></span> In Progress</span>
                <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-sky-400"></span> Not Started</span>
            </div>

            <div class="mt-5 flex items-center justify-between rounded-xl border border-brand-400/25 bg-brand-400/5 px-4 py-3 text-sm">
                <span class="flex items-center gap-2 text-neutral-300">
                    <svg class="size-4 text-brand-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    Audit confidence:
                </span>
                <span class="text-neutral-300"><span class="text-lg font-semibold text-white">{{ $readiness }}%</span> <span class="text-neutral-500">vs last month</span></span>
            </div>
        </div>
    </div>

    {{-- Activity stream / compliance pulse / getting started --}}
    <div class="mt-4 grid gap-4 xl:grid-cols-3">
        <div class="card">
            <div class="flex items-center justify-between">
                <p class="flex items-center gap-2 font-medium text-white">
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-emerald-400"></span>
                    </span>
                    Live Activity Stream
                </p>
                <a href="{{ route('activities.index') }}" class="rounded-full border border-ink-700 px-3 py-1 text-xs text-neutral-400 hover:text-white">Last {{ $activities->count() }}</a>
            </div>
            <table class="mt-4 w-full text-sm">
                <thead>
                    <tr class="border-b border-ink-800 text-left text-neutral-500">
                        <th class="pb-2 font-medium">Event</th>
                        <th class="pb-2 font-medium">Time</th>
                        <th class="pb-2 text-right font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr class="border-b border-ink-800/60 last:border-0">
                            <td class="py-2.5 pr-2">
                                <p class="font-medium text-neutral-100">{{ $activity->event }}</p>
                                <p class="max-w-[180px] truncate text-xs text-neutral-500">{{ $activity->subject }}</p>
                            </td>
                            <td class="whitespace-nowrap py-2.5 pr-2 text-neutral-400">{{ $activity->created_at->diffForHumans(short: true) }}</td>
                            <td class="py-2.5 text-right">
                                @if ($activity->status === 'completed')
                                    <span class="badge border border-emerald-500/30 bg-emerald-500/10 text-emerald-400">Done</span>
                                @elseif ($activity->status === 'attention')
                                    <span class="badge border border-red-500/30 bg-red-500/10 text-red-400">Alert</span>
                                @else
                                    <span class="badge border border-amber-500/30 bg-amber-500/10 text-amber-400">Open</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-neutral-500">No activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $activePct = $policyMix['active'];
            $draftPct = $policyMix['draft'];
            $reviewPct = $policyMix['review'];
        @endphp
        <div class="card">
            <div class="flex items-center justify-between">
                <p class="font-medium text-white">Compliance Pulse</p>
                <span class="text-neutral-600">···</span>
            </div>
            <div class="relative mx-auto mt-4 max-w-[240px]">
                <svg viewBox="0 0 200 110" class="w-full">
                    <path d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" fill="none" stroke="#2b2b31" stroke-width="14" stroke-linecap="round"/>
                    <path d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" fill="none" stroke="#f97316" stroke-width="14" stroke-linecap="round"
                          stroke-dasharray="{{ $activePct }} 100" stroke-dashoffset="0"/>
                    <path d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" fill="none" stroke="#4ade80" stroke-width="14"
                          stroke-dasharray="{{ $draftPct }} 100" stroke-dashoffset="-{{ $activePct }}"/>
                    <path d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" fill="none" stroke="#38bdf8" stroke-width="14"
                          stroke-dasharray="{{ $reviewPct }} 100" stroke-dashoffset="-{{ $activePct + $draftPct }}"/>
                </svg>
                <div class="absolute inset-x-0 bottom-0 text-center">
                    <p class="text-sm text-neutral-400">Policy Coverage</p>
                    <p class="text-3xl font-semibold text-white">{{ $policyCoverage }}%</p>
                </div>
            </div>

            <div class="mt-6 space-y-2">
                @foreach ($policies as $policy)
                    <div class="flex items-center justify-between rounded-xl border border-ink-700/70 bg-ink-850 px-3.5 py-2.5">
                        <span class="truncate pr-2 text-sm text-neutral-200">{{ $policy->name }} ({{ $policy->code }})</span>
                        @if ($policy->status === 'active')
                            <span class="badge bg-emerald-500/10 text-emerald-400">Active</span>
                        @elseif ($policy->status === 'draft')
                            <span class="badge bg-amber-500/10 text-amber-400">Draft</span>
                        @else
                            <span class="badge bg-sky-500/10 text-sky-400">Under Review</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <p class="font-medium text-white">Getting Started</p>
            <div class="mt-4 space-y-2">
                @foreach ($checklist as $item)
                    @if ($item['done'])
                        <div class="flex items-center gap-3 rounded-xl border border-emerald-500/25 bg-emerald-500/5 px-3.5 py-2.5 text-sm text-neutral-100">
                            <svg class="size-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            {{ $item['label'] }}
                        </div>
                    @else
                        <div class="flex items-center gap-3 rounded-xl border border-ink-700/70 bg-ink-850 px-3.5 py-2.5 text-sm text-neutral-300">
                            <span class="size-5 shrink-0 rounded-full border-2 border-neutral-600"></span>
                            {{ $item['label'] }}
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- Annex A theme progress --}}
    <div class="card mt-4">
        <div class="flex items-center justify-between">
            <p class="font-medium text-white">Annex A Progress by Theme</p>
            <a href="{{ route('controls.index') }}" class="text-sm text-brand-300 hover:text-brand-400">View all controls →</a>
        </div>
        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($themeProgress as $theme)
                <div class="rounded-xl border border-ink-700/70 bg-ink-850 p-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-neutral-300">{{ $theme['label'] }}</span>
                        <span class="font-semibold text-white">{{ $theme['pct'] }}%</span>
                    </div>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-ink-700">
                        <div class="h-full rounded-full bg-brand-400" style="width: {{ $theme['pct'] }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-neutral-500">{{ $theme['done'] }} of {{ $theme['total'] }} controls implemented</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
