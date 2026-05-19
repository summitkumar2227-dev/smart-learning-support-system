<x-app-layout>
    @section('header_title', 'Student Directory')

    <div class="glass-card">
        @if(session('student_credentials'))
            @php($credentials = session('student_credentials'))
            <div class="mb-6 rounded-[1.25rem] border border-[#CCD0CF]/20 bg-[#CCD0CF]/10 p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">Generated student login</p>
                        <h3 class="mt-2 text-xl font-black">{{ $credentials['name'] }}</h3>
                        <p class="mt-2 text-sm text-slate-400">Share these details with the student. They can sign in from the Student Portal.</p>
                    </div>
                    <div class="grid gap-3 text-sm sm:grid-cols-3">
                        <div class="rounded-2xl bg-white/5 p-3">
                            <span class="block text-slate-400">Username</span>
                            <b>{{ $credentials['username'] }}</b>
                        </div>
                        <div class="rounded-2xl bg-white/5 p-3">
                            <span class="block text-slate-400">Password</span>
                            <b>{{ $credentials['password'] }}</b>
                        </div>
                        <div class="rounded-2xl bg-white/5 p-3">
                            <span class="block text-slate-400">Email</span>
                            <b>{{ $credentials['email'] }}</b>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-black">Manage Students</h2>
                <p class="text-sm text-slate-400">Search, edit, review performance, and classify learners.</p>
            </div>
            <a href="{{ route('students.create') }}" class="btn-primary">Add Student</a>
        </div>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($students as $student)
                <div class="glass-card bg-white/5">
                    <div class="flex items-center gap-4">
                        <div class="purple-gradient flex h-16 w-16 items-center justify-center rounded-2xl text-xl font-black">{{ strtoupper(substr($student->user->name, 0, 2)) }}</div>
                        <div>
                            <h3 class="font-black">{{ $student->user->name }}</h3>
                            <p class="text-xs text-slate-400">{{ $student->student_code }} - {{ $student->class }}</p>
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Marks</span><b>{{ round($student->avg_marks) }}%</b></div>
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Attendance</span><b>{{ round($student->avg_attendance) }}%</b></div>
                    </div>
                    <div class="mt-5 flex items-center justify-between">
                        <span class="status-pill {{ $student->category === 'Slow Learner' ? 'bg-red-500/20 text-red-200' : ($student->category === 'Advanced Learner' ? 'bg-emerald-500/20 text-emerald-200' : 'bg-blue-500/20 text-blue-200') }}">{{ $student->category }}</span>
                        <a href="{{ route('students.show', $student) }}" class="btn-ghost py-2">Open</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $students->links() }}</div>
    </div>
</x-app-layout>
