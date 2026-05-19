@php
    $portalRole = $role ?? request('role');
    $portal = [
        'student' => [
            'label' => 'Student Portal',
            'tagline' => 'Track progress, tasks, notes, and personal improvement signals.',
            'accent' => 'student-accent',
            'metric' => 'Daily Growth Map',
            'stat' => '86%',
            'statLabel' => 'task clarity',
        ],
        'teacher' => [
            'label' => 'Teacher Studio',
            'tagline' => 'Spot weak learners early, publish support plans, and guide every cohort.',
            'accent' => 'teacher-accent',
            'metric' => 'Class Insight Grid',
            'stat' => '2x',
            'statLabel' => 'faster intervention',
        ],
        'admin' => [
            'label' => 'Admin Command',
            'tagline' => 'Manage teachers, students, reports, and system-wide learning health.',
            'accent' => 'admin-accent',
            'metric' => 'Institution Pulse',
            'stat' => '360',
            'statLabel' => 'degree view',
        ],
    ][$portalRole] ?? [
        'label' => 'Choose Your Portal',
        'tagline' => 'A focused learning support system for students, teachers, and administrators.',
        'accent' => 'system-accent',
        'metric' => 'Smart Support',
        'stat' => 'AI',
        'statLabel' => 'learning companion',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $portal['label'] }} - {{ config('app.name', 'Smart Learning Support System') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-shell {{ $portal['accent'] }} min-h-screen overflow-x-hidden font-sans text-white">
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="auth-grid absolute inset-0"></div>
        <div class="aurora aurora-one"></div>
        <div class="aurora aurora-two"></div>
        <div class="aurora aurora-three"></div>
    </div>

    <main class="mx-auto grid min-h-screen max-w-7xl items-center gap-8 px-4 py-8 lg:grid-cols-[1.05fr_0.95fr]">
        <section class="auth-story hidden lg:block">
            <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-3 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur">
                <x-brand-logo />
            </a>

            <p class="mb-4 inline-flex rounded-full border border-white/10 bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.26em] text-white/75">{{ $portal['label'] }}</p>
            <h1 class="max-w-3xl text-6xl font-black leading-[1.03] tracking-normal">Learning support that feels calm, clear, and alive.</h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-white/70">{{ $portal['tagline'] }}</p>

            <div class="mt-10 grid max-w-2xl grid-cols-3 gap-4">
                <div class="auth-stat-card">
                    <span>{{ $portal['stat'] }}</span>
                    <p>{{ $portal['statLabel'] }}</p>
                </div>
                <div class="auth-stat-card">
                    <span>60%</span>
                    <p>attendance alert</p>
                </div>
                <div class="auth-stat-card">
                    <span>40%</span>
                    <p>marks threshold</p>
                </div>
            </div>

            <div data-float class="auth-orbit-card mt-10 max-w-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-white/55">{{ $portal['metric'] }}</p>
                        <h2 class="mt-2 text-2xl font-black">Role-aware academic cockpit</h2>
                    </div>
                    <div class="h-14 w-14 rounded-2xl bg-white/10"></div>
                </div>
                <div class="mt-7 grid grid-cols-4 gap-3">
                    <div class="signal-bar h-28"></div>
                    <div class="signal-bar h-20"></div>
                    <div class="signal-bar h-32"></div>
                    <div class="signal-bar h-24"></div>
                </div>
            </div>
        </section>

        <section class="mx-auto w-full max-w-[29rem]">
            <div class="mb-6 text-center lg:hidden">
                <a href="{{ route('home') }}" class="mx-auto mb-4 inline-flex"><x-brand-logo compact /></a>
                <h1 class="text-2xl font-black">{{ $portal['label'] }}</h1>
                <p class="mt-2 text-sm text-white/60">{{ $portal['tagline'] }}</p>
            </div>

            <div class="auth-panel">
                {{ $slot }}
            </div>
        </section>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.gsap) return;
            gsap.from('.auth-story > *', { y: 20, duration: .65, stagger: .06, ease: 'power3.out', clearProps: 'transform' });
            gsap.from('.auth-panel', { y: 22, scale: .985, duration: .7, ease: 'expo.out', clearProps: 'transform' });
            gsap.to('[data-float]', { y: 14, rotate: 1, duration: 2.8, repeat: -1, yoyo: true, ease: 'sine.inOut' });
            gsap.to('.aurora', { x: 20, y: -16, duration: 5, repeat: -1, yoyo: true, ease: 'sine.inOut', stagger: .6 });
        });
    </script>
</body>
</html>
