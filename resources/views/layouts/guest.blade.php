<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — CompliSight</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-950 font-sans text-neutral-200 antialiased">
<div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-12">
    <div class="pointer-events-none absolute -top-40 left-1/2 h-96 w-[42rem] -translate-x-1/2 rounded-full bg-brand-400/10 blur-3xl"></div>

    <div class="w-full max-w-md">
        <div class="mb-8 flex items-center justify-center gap-2">
            <span class="flex size-10 items-center justify-center rounded-xl bg-brand-400 text-lg font-bold text-neutral-950">C</span>
            <span class="text-2xl font-semibold text-white">CompliSight</span>
        </div>

        <div class="card p-8">
            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-neutral-600">
            ISO/IEC 27001:2022 compliance control room
        </p>
    </div>
</div>
</body>
</html>
