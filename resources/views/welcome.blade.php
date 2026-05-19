<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Learning Support System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-cinematic overflow-x-hidden font-sans">
    <nav class="fixed inset-x-0 top-0 z-50 px-4 py-4">
        <div class="glass mx-auto flex max-w-7xl items-center justify-between rounded-[1.5rem] px-5 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <x-brand-logo />
            </a>
            <div class="hidden items-center gap-7 text-sm font-semibold text-slate-300 md:flex">
                <a href="#features" class="hover:text-white">Features</a>
                <a href="#stats" class="hover:text-white">Impact</a>
                <a href="#testimonials" class="hover:text-white">Stories</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
                @else
                    <a href="#portals" class="btn-ghost hidden sm:inline-flex">Portals</a>
                    <a href="{{ route('login.role', 'admin') }}" class="btn-primary">School Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="hero-cosmos relative min-h-screen overflow-hidden px-4 pb-20 pt-32 sm:pt-40">
        <div class="absolute inset-0 -z-10">
            <div class="star-field"></div>
            <div class="hero-nebula hero-nebula-one"></div>
            <div class="hero-nebula hero-nebula-two"></div>
        </div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1fr_0.9fr]">
            <div class="hero-copy">
                <p class="hero-eyebrow mb-5 inline-flex">Nursery to Class 12 learner orbit</p>
                <h1 class="hero-title max-w-5xl text-5xl font-black leading-[1.02] tracking-normal sm:text-7xl">
                    Empowering Every Student Through Smart Learning
                </h1>
                <p class="mt-7 max-w-2xl text-lg leading-8 text-slate-300 sm:text-xl">
                    A complete school-level system for attendance, subject marks, quizzes, assignments, remedial plans, and student improvement from early classes to senior secondary.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary px-8 py-4">Open Dashboard</a>
                    @else
                        <a href="#portals" class="btn-primary px-8 py-4">Choose Portal</a>
                    @endauth
                    <a href="#features" class="btn-ghost px-8 py-4">Explore Features</a>
                </div>
            </div>

            <div class="learning-orbit-stage relative h-[560px] perspective-[1400px]" aria-hidden="true">
                <div class="orbit-ring orbit-ring-one"></div>
                <div class="orbit-ring orbit-ring-two"></div>
                <div class="learning-planet" data-float>
                    <div class="planet-glow"></div>
                    <div class="planet-surface">
                        <span class="continent continent-one"></span>
                        <span class="continent continent-two"></span>
                        <span class="continent continent-three"></span>
                        <span class="planet-line line-one"></span>
                        <span class="planet-line line-two"></span>
                    </div>
                </div>

                <div data-float class="orbit-card orbit-card-left">
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-slate-300">Daily Attendance</p>
                    <div class="mt-4 grid h-28 grid-cols-6 gap-2">
                        @foreach([88, 74, 92, 66, 81, 95] as $value)
                            <div class="flex items-end rounded-xl bg-[#CCD0CF]/10 p-1">
                                <span class="block w-full rounded-lg bg-[#CCD0CF]/70" style="height: {{ $value }}%"></span>
                            </div>
                        @endforeach
                    </div>
                    <b class="mt-4 block text-2xl">92%</b>
                </div>

                <div data-float class="orbit-card orbit-card-right">
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-slate-300">Learner Classification</p>
                    <div class="mt-5 space-y-4">
                        <div class="flex items-center justify-between rounded-2xl bg-red-500/10 p-4 text-red-100"><span>Needs support</span><b>12</b></div>
                        <div class="flex items-center justify-between rounded-2xl bg-white/10 p-4 text-slate-200"><span>On track</span><b>84</b></div>
                        <div class="flex items-center justify-between rounded-2xl bg-[#CCD0CF]/10 p-4 text-slate-100"><span>Advanced</span><b>31</b></div>
                    </div>
                </div>

                <div data-float class="orbit-card orbit-card-bottom">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-slate-300">Subject Mastery</p>
                            <h3 class="mt-2 text-2xl font-black">School progress orbit</h3>
                        </div>
                        <span class="purple-gradient rounded-2xl px-4 py-3 text-sm font-bold">K-12</span>
                    </div>
                    <div class="mt-6 grid grid-cols-4 gap-3">
                        @foreach(['Math', 'Sci', 'Eng', 'EVS'] as $subject)
                            <div class="flex h-24 items-end justify-center rounded-2xl bg-[#CCD0CF]/10 p-3 text-xs font-black text-slate-300">{{ $subject }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="px-4 py-24">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.28em] text-purple-200">Platform tools</p>
                    <h2 class="mt-3 text-4xl font-black">Premium dashboards, real academic action.</h2>
                </div>
                <p class="max-w-xl text-slate-400">Teachers manage attendance, marks, quiz performance, tasks, assignments, and remedial notes while students see focused daily guidance.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach([
                    ['Slow Learner Detection', 'Automatic classification using attendance, marks, quizzes, and assignment completion.'],
                    ['Teacher Analytics', 'Charts, weak-student tracking, remedial upload, task assignment, and student CRUD.'],
                    ['Student Growth Studio', 'Weak subjects, AI-style suggestions, progress history, daily tasks, and notes.'],
                ] as $feature)
                    <div class="glass-card">
                        <div class="purple-gradient mb-6 h-14 w-14 rounded-2xl"></div>
                        <h3 class="text-xl font-black">{{ $feature[0] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-400">{{ $feature[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="portals" class="px-4 py-24">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 max-w-3xl">
                <p class="text-sm font-black uppercase tracking-[0.28em] text-teal-200">Role pathways</p>
                <h2 class="mt-3 text-4xl font-black">One system, three focused experiences.</h2>
                <p class="mt-4 text-slate-400">Each role enters through a dedicated portal with a matching visual tone and role-safe login check.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach([
                    ['student', 'Student Portal', 'Progress graphs, weak subjects, tasks, notes, and guidance.', 'from-sky-500/35 via-teal-400/24 to-lime-300/12'],
                    ['teacher', 'Teacher Studio', 'Attendance, marks, assignments, remedial plans, and analytics.', 'from-violet-500/32 via-blue-500/22 to-amber-300/12'],
                    ['admin', 'Admin Command', 'Teachers, students, reports, learner distribution, and activity.', 'from-slate-400/28 via-blue-500/20 to-yellow-300/12'],
                ] as $portal)
                    <a href="{{ route('login.role', $portal[0]) }}" class="glass-card group relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $portal[3] }} transition"></div>
                        <div class="relative">
                            <div class="brand-mark mb-8">{{ strtoupper(substr($portal[0], 0, 1)) }}</div>
                            <h3 class="text-2xl font-black">{{ $portal[1] }}</h3>
                            <p class="mt-3 min-h-16 text-sm leading-6 text-slate-300">{{ $portal[2] }}</p>
                            <span class="mt-7 inline-flex text-sm font-black text-white">Open portal</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="stats" class="px-4 py-24">
        <div class="glass mx-auto grid max-w-7xl gap-6 rounded-[2rem] p-8 text-center md:grid-cols-4">
            @foreach([['60%', 'Attendance risk threshold'], ['40%', 'Marks and quiz alert'], ['24/7', 'Dashboard access'], ['CSV', 'Downloadable reports']] as $stat)
                <div>
                    <p class="text-4xl font-black text-gradient">{{ $stat[0] }}</p>
                    <p class="mt-2 text-sm text-slate-400">{{ $stat[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="testimonials" class="px-4 py-24">
        <div class="mx-auto grid max-w-7xl gap-6 md:grid-cols-3">
            @foreach(['The slow learner dashboard made intervention measurable.', 'Students finally see what to improve each day.', 'Reports are clean enough for school reviews.'] as $quote)
                <div class="glass-card">
                    <p class="text-lg font-semibold leading-8">"{{ $quote }}"</p>
                    <p class="mt-6 text-sm text-purple-200">Academic coordinator</p>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="border-t border-white/10 px-4 py-10 text-center text-sm text-slate-500">
        Smart Learning Support System 2026
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.from('.hero-copy > *', { y: 28, duration: 0.65, stagger: 0.08, ease: 'power3.out', clearProps: 'transform' });
            gsap.from('.glass-card', { y: 20, duration: 0.65, stagger: 0.05, ease: 'power2.out', clearProps: 'transform' });
            gsap.to('[data-float]', { y: 14, duration: 2.5, repeat: -1, yoyo: true, ease: 'sine.inOut', stagger: 0.25 });
        });
    </script>
</body>
</html>
