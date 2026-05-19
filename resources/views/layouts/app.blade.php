@php
    $role = Auth::user()->role ?: 'student';
    $roleMeta = [
        'student' => ['label' => 'Student Growth Space', 'accent' => 'from-[#9BA8AB]/18 via-[#4A5C6A]/12 to-transparent', 'search' => route('dashboard')],
        'teacher' => ['label' => 'Teacher Intervention Studio', 'accent' => 'from-[#9BA8AB]/18 via-[#253745]/16 to-transparent', 'search' => route('students.index')],
        'admin' => ['label' => 'Institution Command Center', 'accent' => 'from-[#CCD0CF]/16 via-[#4A5C6A]/12 to-transparent', 'search' => route('admin.users')],
    ][$role] ?? [
        'label' => 'Student Growth Space',
        'accent' => 'from-[#9BA8AB]/18 via-[#4A5C6A]/12 to-transparent',
        'search' => route('dashboard'),
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Smart Learning Support System') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans role-{{ $role }}">
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="absolute inset-0 learning-topology"></div>
    </div>

    <div class="min-h-screen lg:flex">
        @include('layouts.sidebar')

        <main class="min-h-screen flex-1 px-4 py-6 sm:px-6 lg:ml-32 lg:px-10">
            <header class="glass mb-8 overflow-hidden rounded-[1.6rem]">
                <div class="relative p-5 sm:p-6">
                    <div class="absolute inset-0 bg-gradient-to-r {{ $roleMeta['accent'] }}"></div>
                    <div class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.28em] text-white/55">{{ $roleMeta['label'] }}</p>
                            <h1 class="mt-2 text-2xl font-black tracking-normal sm:text-4xl">@yield('header_title', 'Dashboard')</h1>
                            <p class="mt-2 text-sm text-slate-300">Welcome back, {{ Auth::user()->name }}. Your workspace is tuned for {{ $role }} decisions.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="GET" action="{{ $roleMeta['search'] }}" class="hidden sm:block">
                                <input name="search" value="{{ request('search') }}" class="form-input-glass h-11 w-60" placeholder="Search workspace">
                            </form>
                            <button type="button" data-theme-toggle class="btn-ghost h-11 px-4" title="Toggle theme">
                                <span data-theme-label>Light</span>
                            </button>
                            <a href="{{ route('profile.edit') }}" class="btn-ghost h-11 px-4">Profile</a>
                        </div>
                    </div>
                </div>
            </header>

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-400/20 bg-red-500/10 px-5 py-4 text-sm text-red-100">
                    {{ $errors->first() }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const applyThemeLabel = () => {
                document.querySelectorAll('[data-theme-label]').forEach((label) => {
                    label.textContent = document.body.classList.contains('light-mode') ? 'Dark' : 'Light';
                });
            };

            if (localStorage.getItem('smart-theme') === 'light') document.body.classList.add('light-mode');
            applyThemeLabel();

            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    document.body.classList.toggle('light-mode');
                    localStorage.setItem('smart-theme', document.body.classList.contains('light-mode') ? 'light' : 'dark');
                    applyThemeLabel();
                });
            });

            if (window.Chart) {
                const chartColor = document.body.classList.contains('light-mode') ? '#06141B' : '#CCD0CF';
                const chartBorder = document.body.classList.contains('light-mode') ? 'rgba(74,92,106,.28)' : 'rgba(155,168,171,.22)';
                Chart.defaults.color = chartColor;
                Chart.defaults.borderColor = chartBorder;
                Chart.defaults.font.weight = '700';
            }

            if (window.gsap) {
                gsap.from('header, .glass-card', { y: 18, duration: 0.52, stagger: 0.035, ease: 'power3.out', clearProps: 'transform' });
                gsap.to('[data-float]', { y: 10, duration: 2.6, repeat: -1, yoyo: true, ease: 'sine.inOut', stagger: 0.18 });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
