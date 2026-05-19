@php
    $activeRole = $role ?? request('role');
    $portals = [
        'student' => ['title' => 'Student', 'login_id' => 'stu1001', 'hint' => 'Progress, notes, tasks'],
        'teacher' => ['title' => 'Teacher', 'login_id' => 'teacher', 'hint' => 'Class analytics, remedial plans'],
        'admin' => ['title' => 'Admin', 'login_id' => 'admin', 'hint' => 'Users, teachers, students, reports'],
    ];
@endphp

<x-guest-layout :role="$activeRole">
    <div class="mb-7">
        <p class="text-xs font-black uppercase tracking-[0.28em] text-white/45">Secure sign in</p>
        <h2 class="mt-3 text-3xl font-black">{{ $activeRole ? $portals[$activeRole]['title'].' Portal' : 'Select a Portal' }}</h2>
        <p class="mt-2 text-sm leading-6 text-white/58">
            {{ $activeRole ? $portals[$activeRole]['hint'] : 'Choose your role first for a tailored workspace and safer routing.' }}
        </p>
    </div>

    <div class="mb-6 grid grid-cols-3 gap-2 rounded-2xl border border-white/10 bg-white/[0.04] p-2">
        @foreach($portals as $key => $portal)
            <a href="{{ route('login.role', $key) }}" class="portal-tab {{ $activeRole === $key ? 'active' : '' }}">
                <span>{{ $portal['title'] }}</span>
            </a>
        @endforeach
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        @if($activeRole)
            <input type="hidden" name="role" value="{{ $activeRole }}">
        @endif

        <div>
            <label class="mb-2 block text-sm font-bold text-white/70">School ID</label>
            <input id="login_id" type="text" name="login_id" value="{{ old('login_id', $activeRole ? $portals[$activeRole]['login_id'] : '') }}" required autofocus class="form-input-glass" placeholder="admin, teacher, or student ID" autocomplete="username">
            <x-input-error :messages="$errors->get('login_id')" class="mt-2" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-bold text-white/70">Password</label>
            <input id="password" type="password" name="password" required class="form-input-glass" placeholder="password" autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="inline-flex items-center">
                <input type="checkbox" class="rounded border-white/10 bg-white/5 text-emerald-500 focus:ring-emerald-400" name="remember">
                <span class="ms-2 text-sm text-white/55">Remember me</span>
            </label>
            <span class="text-sm text-white/55">Password reset: contact school admin</span>
        </div>

        <button type="submit" class="btn-primary w-full">{{ $activeRole ? 'Enter '.$portals[$activeRole]['title'].' Workspace' : 'Sign In' }}</button>

        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4 text-sm text-white/58">
            Login is closed to issued school IDs only. Default admin ID: <b class="text-white">admin</b>
        </div>

        <p class="text-center text-sm text-white/52">New accounts are created only by the school admin.</p>
    </form>
</x-guest-layout>
