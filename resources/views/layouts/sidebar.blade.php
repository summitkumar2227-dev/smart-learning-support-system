<aside class="sticky top-0 z-40 flex items-center justify-between gap-3 p-4 lg:fixed lg:left-5 lg:top-5 lg:bottom-5 lg:w-24 lg:flex-col lg:rounded-[2rem] lg:p-5 glass">
    <a href="{{ route('home') }}" class="inline-flex" title="Home"><x-brand-logo compact /></a>

    <nav class="flex flex-1 items-center justify-center gap-2 overflow-x-auto lg:flex-col lg:gap-4">
        <a href="{{ route('dashboard') }}" class="sidebar-icon {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4v9Zm10 7h6V4h-6v16ZM4 20h6v-3H4v3Z"/></svg>
        </a>

        @if(! Auth::user()->isStudent())
            <a href="{{ route('students.index') }}" class="sidebar-icon {{ request()->routeIs('students.*') ? 'active' : '' }}" title="Students">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm14 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </a>
            <a href="{{ route('attendance.index') }}" class="sidebar-icon {{ request()->routeIs('attendance.*') ? 'active' : '' }}" title="Attendance">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
            </a>
        @endif

        <a href="{{ route('remedial.index') }}" class="sidebar-icon {{ request()->routeIs('remedial.*') ? 'active' : '' }}" title="Remedial">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg>
        </a>

        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.users') }}" class="sidebar-icon {{ request()->routeIs('admin.*') ? 'active' : '' }}" title="Admin">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 7v6c0 5 3.4 7.7 8 8 4.6-.3 8-3 8-8V7l-8-4Z"/></svg>
            </a>
        @endif
    </nav>

    <div class="flex items-center gap-2 lg:flex-col">
        <div class="hidden h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-xs font-black uppercase text-white/70 sm:flex">
            {{ substr(Auth::user()->role, 0, 1) }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-icon text-red-300" title="Logout">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5M15 12H3m18 8V4"/></svg>
            </button>
        </form>
    </div>
</aside>
