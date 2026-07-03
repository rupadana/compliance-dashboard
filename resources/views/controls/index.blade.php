@extends('layouts.app')

@section('title', 'Annex A Controls')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-white">Annex A Controls</h1>
            <p class="mt-1 text-neutral-400">ISO/IEC 27001:2022 — 93 controls across four themes</p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search code or name..." class="field w-52">
            <select name="theme" class="field w-44">
                <option value="">All themes</option>
                @foreach (\App\Models\IsoControl::THEMES as $key => $label)
                    <option value="{{ $key }}" @selected(request('theme') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="field w-44">
                <option value="">All statuses</option>
                @foreach (\App\Models\IsoControl::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-ghost">Filter</button>
        </form>
    </div>

    <div class="card mt-6 overflow-x-auto p-0">
        <table class="w-full min-w-[720px] text-sm">
            <thead>
                <tr class="border-b border-ink-800 text-left text-neutral-500">
                    <th class="px-5 py-3 font-medium">Control</th>
                    <th class="px-5 py-3 font-medium">Theme</th>
                    <th class="px-5 py-3 font-medium">Owner</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($controls as $control)
                    <tr class="border-b border-ink-800/60 last:border-0 hover:bg-ink-850/50">
                        <td class="px-5 py-3">
                            <span class="font-mono text-xs text-brand-300">A.{{ $control->code }}</span>
                            <p class="font-medium text-neutral-100">{{ $control->name }}</p>
                        </td>
                        <td class="px-5 py-3 text-neutral-400">{{ $control->themeLabel() }}</td>
                        <td class="px-5 py-3 text-neutral-400">{{ $control->owner }}</td>
                        <td class="px-5 py-3" colspan="2">
                            <form method="POST" action="{{ route('controls.update', $control) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="field w-40 py-1.5 text-xs
                                    @if($control->status === 'implemented') !border-emerald-500/40 !text-emerald-300
                                    @elseif($control->status === 'in_progress') !border-amber-500/40 !text-amber-300
                                    @elseif($control->status === 'not_applicable') !text-neutral-500
                                    @else !border-sky-500/40 !text-sky-300 @endif">
                                    @foreach (\App\Models\IsoControl::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($control->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-ghost px-3 py-1.5 text-xs">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-neutral-500">No controls match your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $controls->links() }}
    </div>
@endsection
