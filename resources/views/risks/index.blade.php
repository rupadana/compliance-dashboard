@extends('layouts.app')

@section('title', 'Risk Register')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-white">Risk Register</h1>
            <p class="mt-1 text-neutral-400">Identify, score, and treat information security risks</p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="severity" class="field w-40">
                <option value="">All severities</option>
                @foreach (\App\Models\Risk::SEVERITIES as $key => $label)
                    <option value="{{ $key }}" @selected(request('severity') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="field w-40">
                <option value="">All statuses</option>
                @foreach (\App\Models\Risk::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-ghost">Filter</button>
        </form>
    </div>

    <details class="card mt-6 p-0 open:pb-5">
        <summary class="cursor-pointer select-none px-5 py-4 font-medium text-brand-300 hover:text-brand-400">+ Register a risk</summary>
        <form method="POST" action="{{ route('risks.store') }}" class="grid gap-3 px-5 pt-2 md:grid-cols-6">
            @csrf
            <div class="md:col-span-3">
                <input name="title" value="{{ old('title') }}" placeholder="Risk description" required class="field">
                @error('title') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <select name="severity" class="field">
                @foreach (\App\Models\Risk::SEVERITIES as $key => $label)
                    <option value="{{ $key }}" @selected(old('severity') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="likelihood" class="field">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected((int) old('likelihood') === $i)>Likelihood {{ $i }}</option>
                @endfor
            </select>
            <select name="impact" class="field">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected((int) old('impact') === $i)>Impact {{ $i }}</option>
                @endfor
            </select>
            <input name="owner" value="{{ old('owner') }}" placeholder="Owner" class="field md:col-span-2">
            <input name="control_code" value="{{ old('control_code') }}" placeholder="Related control (e.g. 8.7)" class="field md:col-span-2">
            <div class="flex items-end md:col-span-2">
                <button type="submit" class="btn-primary w-full">Register</button>
            </div>
        </form>
    </details>

    <div class="card mt-4 overflow-x-auto p-0">
        <table class="w-full min-w-[820px] text-sm">
            <thead>
                <tr class="border-b border-ink-800 text-left text-neutral-500">
                    <th class="px-5 py-3 font-medium">Risk</th>
                    <th class="px-5 py-3 font-medium">Severity</th>
                    <th class="px-5 py-3 font-medium">Score</th>
                    <th class="px-5 py-3 font-medium">Owner</th>
                    <th class="px-5 py-3 font-medium">Control</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($risks as $risk)
                    <tr class="border-b border-ink-800/60 last:border-0 hover:bg-ink-850/50">
                        <td class="max-w-xs px-5 py-3 font-medium text-neutral-100">{{ $risk->title }}</td>
                        <td class="px-5 py-3">
                            @if ($risk->severity === 'critical')
                                <span class="badge border border-red-500/40 bg-red-500/10 text-red-400">Critical</span>
                            @elseif ($risk->severity === 'high')
                                <span class="badge border border-orange-500/40 bg-orange-500/10 text-orange-400">High</span>
                            @elseif ($risk->severity === 'medium')
                                <span class="badge border border-amber-500/40 bg-amber-500/10 text-amber-400">Medium</span>
                            @else
                                <span class="badge border border-emerald-500/40 bg-emerald-500/10 text-emerald-400">Low</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-neutral-300">{{ $risk->score() }} <span class="text-xs text-neutral-600">({{ $risk->likelihood }}×{{ $risk->impact }})</span></td>
                        <td class="px-5 py-3 text-neutral-400">{{ $risk->owner }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-brand-300">{{ $risk->control_code ? 'A.'.$risk->control_code : '—' }}</td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('risks.update', $risk) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="field w-32 py-1.5 text-xs">
                                    @foreach (\App\Models\Risk::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($risk->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-ghost px-3 py-1.5 text-xs">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-neutral-500">No risks match your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
