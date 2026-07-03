@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <h1 class="text-xl font-semibold text-white">Welcome back</h1>
    <p class="mt-1 text-sm text-neutral-400">Sign in to your compliance control room.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="email" placeholder="you@company.com" class="field">
            @error('email')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-300">Password</label>
            <input id="password" name="password" type="password" required
                   autocomplete="current-password" placeholder="••••••••" class="field">
            @error('password')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-neutral-400">
                <input type="checkbox" name="remember" class="size-4 rounded border-ink-700 bg-ink-850 text-brand-400 focus:ring-brand-400/30">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn-primary w-full py-2.5">Sign in</button>
    </form>

    <div class="mt-5 rounded-xl border border-ink-700 bg-ink-850 px-4 py-3 text-xs text-neutral-400">
        Demo account: <span class="font-mono text-neutral-200">demo@example.com</span> / <span class="font-mono text-neutral-200">password</span>
    </div>

    <p class="mt-6 text-center text-sm text-neutral-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-brand-300 hover:text-brand-400">Create one</a>
    </p>
@endsection
