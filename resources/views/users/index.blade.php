@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div>
        <h1 class="text-2xl font-semibold text-white">Users</h1>
        <p class="mt-1 text-neutral-400">Team members with access to the compliance workspace</p>
    </div>

    <div class="card mt-6 overflow-x-auto p-0">
        <table class="w-full min-w-[560px] text-sm">
            <thead>
                <tr class="border-b border-ink-800 text-left text-neutral-500">
                    <th class="px-5 py-3 font-medium">Name</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Role</th>
                    <th class="px-5 py-3 font-medium">Joined</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-b border-ink-800/60 last:border-0 hover:bg-ink-850/50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex size-8 items-center justify-center rounded-full bg-gradient-to-br from-brand-400 to-amber-600 text-xs font-bold text-neutral-950">
                                    {{ strtoupper(mb_substr($user->name, 0, 2)) }}
                                </span>
                                <span class="font-medium text-neutral-100">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-neutral-400">{{ $user->email }}</td>
                        <td class="px-5 py-3"><span class="badge bg-ink-800 text-brand-300">{{ $user->role }}</span></td>
                        <td class="px-5 py-3 text-neutral-400">{{ $user->created_at->format('M j, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
