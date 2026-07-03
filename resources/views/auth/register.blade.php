@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
    <h1 class="text-xl font-semibold text-white">Create your account</h1>
    <p class="mt-1 text-sm text-neutral-400">Start tracking your ISO 27001 certification journey.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-300">Full name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   autocomplete="name" placeholder="Afrin Sinthya" class="field">
            @error('name')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   autocomplete="email" placeholder="you@company.com" class="field">
            @error('email')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-300">Password</label>
            <input id="password" name="password" type="password" required
                   autocomplete="new-password" placeholder="Min. 8 characters" class="field">
            @error('password')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-300">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   autocomplete="new-password" placeholder="Repeat your password" class="field">
        </div>

        <button type="submit" class="btn-primary w-full py-2.5">Create account</button>
    </form>

    <p class="mt-6 text-center text-sm text-neutral-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-300 hover:text-brand-400">Sign in</a>
    </p>
@endsection
