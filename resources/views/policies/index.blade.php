@extends('layouts.app')

@section('title', 'Policies')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-white">Policies & Documents</h1>
            <p class="mt-1 text-neutral-400">ISMS policy library — keep every document approved and current</p>
        </div>
    </div>

    <details class="card mt-6 p-0 open:pb-5">
        <summary class="cursor-pointer select-none px-5 py-4 font-medium text-brand-300 hover:text-brand-400">+ New policy</summary>
        <form method="POST" action="{{ route('policies.store') }}" class="grid gap-3 px-5 pt-2 md:grid-cols-5">
            @csrf
            <div>
                <input name="code" value="{{ old('code') }}" placeholder="Code (e.g. CRY-009)" required class="field">
                @error('code') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <input name="name" value="{{ old('name') }}" placeholder="Policy name" required class="field">
                @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <select name="status" class="field">
                @foreach (\App\Models\Policy::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input name="owner" value="{{ old('owner') }}" placeholder="Owner" class="field">
            <div class="md:col-span-4">
                <label class="text-xs text-neutral-500">Next review date</label>
                <input type="date" name="review_due_at" value="{{ old('review_due_at') }}" class="field mt-1 md:w-56">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">Create</button>
            </div>
        </form>
    </details>

    <div class="card mt-4 overflow-x-auto p-0">
        <table class="w-full min-w-[720px] text-sm">
            <thead>
                <tr class="border-b border-ink-800 text-left text-neutral-500">
                    <th class="px-5 py-3 font-medium">Code</th>
                    <th class="px-5 py-3 font-medium">Policy</th>
                    <th class="px-5 py-3 font-medium">Owner</th>
                    <th class="px-5 py-3 font-medium">Next review</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($policies as $policy)
                    <tr class="border-b border-ink-800/60 last:border-0 hover:bg-ink-850/50">
                        <td class="px-5 py-3 font-mono text-xs text-brand-300">{{ $policy->code }}</td>
                        <td class="px-5 py-3 font-medium text-neutral-100">{{ $policy->name }}</td>
                        <td class="px-5 py-3 text-neutral-400">{{ $policy->owner }}</td>
                        <td class="px-5 py-3 text-neutral-400">{{ $policy->review_due_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('policies.update', $policy) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="field w-36 py-1.5 text-xs
                                    @if($policy->status === 'active') !border-emerald-500/40 !text-emerald-300
                                    @elseif($policy->status === 'draft') !border-amber-500/40 !text-amber-300
                                    @else !border-sky-500/40 !text-sky-300 @endif">
                                    @foreach (\App\Models\Policy::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($policy->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-ghost px-3 py-1.5 text-xs">Save</button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('policies.destroy', $policy) }}"
                                  onsubmit="return confirm('Remove policy {{ $policy->code }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-neutral-500 transition hover:text-red-400" title="Remove">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-neutral-500">No policies yet — create your first one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
