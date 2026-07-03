@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
    <div>
        <h1 class="text-2xl font-semibold text-white">Audit Log</h1>
        <p class="mt-1 text-neutral-400">Every compliance event, recorded for your certification evidence trail</p>
    </div>

    <div class="card mt-6 overflow-x-auto p-0">
        <table class="w-full min-w-[720px] text-sm">
            <thead>
                <tr class="border-b border-ink-800 text-left text-neutral-500">
                    <th class="px-5 py-3 font-medium">Event</th>
                    <th class="px-5 py-3 font-medium">Subject</th>
                    <th class="px-5 py-3 font-medium">Actor</th>
                    <th class="px-5 py-3 font-medium">When</th>
                    <th class="px-5 py-3 text-right font-medium">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr class="border-b border-ink-800/60 last:border-0 hover:bg-ink-850/50">
                        <td class="px-5 py-3 font-medium text-neutral-100">{{ $activity->event }}</td>
                        <td class="max-w-xs truncate px-5 py-3 text-neutral-400">{{ $activity->subject }}</td>
                        <td class="px-5 py-3 text-neutral-400">{{ $activity->actor ?? 'System' }}</td>
                        <td class="whitespace-nowrap px-5 py-3 text-neutral-400" title="{{ $activity->created_at }}">{{ $activity->created_at->diffForHumans() }}</td>
                        <td class="px-5 py-3 text-right">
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
                    <tr><td colspan="5" class="px-5 py-8 text-center text-neutral-500">No events recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $activities->links() }}
    </div>
@endsection
