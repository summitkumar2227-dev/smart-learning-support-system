<x-app-layout>
    @section('header_title', 'Teacher Dashboard')

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-5">
        @foreach([
            ['Students', $stats['total_students'], 'student'],
            ['Slow Learners', $stats['slow_learners'], 'alert'],
            ['Avg Attendance', $stats['avg_attendance'].'%', 'users'],
            ['Avg Marks', $stats['avg_marks'].'%', 'chart'],
            ['Quiz Avg', $stats['avg_quiz'].'%', 'book'],
        ] as $card)
            <div class="glass-card">
                <div class="metric-icon mb-5"><x-ui-icon :name="$card[2]" /></div>
                <p class="text-sm text-slate-400">{{ $card[0] }}</p>
                <h3 class="mt-2 text-3xl font-black">{{ $card[1] }}</h3>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_0.8fr]">
        <div class="glass-card">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-xl font-black">Subject Performance Analytics</h2>
                <a class="btn-primary py-2" href="{{ route('reports.download') }}">Download Report</a>
            </div>
            <canvas id="subjectChart" height="120"></canvas>
        </div>
        <div class="glass-card">
            <h2 class="text-xl font-black">Weak Students</h2>
            <div class="mt-5 space-y-3">
                @forelse($stats['slow_students_list'] as $student)
                    <a href="{{ route('students.show', $student) }}" class="flex items-center justify-between rounded-2xl border border-red-400/20 bg-red-500/10 p-4">
                        <span>
                            <b class="block">{{ $student->user->name }}</b>
                            <small class="text-slate-400">{{ $student->student_code }} - {{ $student->class }}</small>
                        </span>
                        <span class="text-sm font-bold text-red-200">{{ round($student->avg_marks) }}%</span>
                    </a>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No slow learners currently flagged.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="glass-card xl:col-span-2">
            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-xl font-black">Class Sections</h2>
                    <p class="text-sm text-slate-400">Open a class section to review students and update marks, attendance, tasks, or support notes.</p>
                </div>
            </div>
            <div class="space-y-4">
                @forelse($stats['all_students']->groupBy('class')->sortKeys() as $class => $classStudents)
                    <section class="rounded-[1.35rem] border border-white/10 bg-white/[0.045] p-4 shadow-[inset_0_1px_0_rgba(255,255,255,.08)] transition hover:border-white/20 hover:bg-white/[0.07]">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-[0.68rem] font-black uppercase tracking-[0.24em] text-slate-400">Class Section</p>
                                <h3 class="mt-1 text-2xl font-black">{{ $class }}</h3>
                            </div>
                            <span class="status-pill bg-white/10 text-slate-200">{{ $classStudents->count() }} students</span>
                        </div>

                        <div class="mt-4 grid gap-3 md:grid-cols-2">
                            @foreach($classStudents as $student)
                                <a href="{{ route('students.show', $student) }}" class="group rounded-[1.15rem] border border-white/10 bg-[#06141B]/35 p-4 transition hover:-translate-y-0.5 hover:border-[#9BA8AB]/45 hover:bg-white/10">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl border border-white/10 bg-white/10 text-sm font-black text-white shadow-lg">
                                                {{ collect(explode(' ', $student->user->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="truncate font-black">{{ $student->user->name }}</h4>
                                                <p class="text-xs text-slate-400">{{ $student->student_code }}</p>
                                            </div>
                                        </div>
                                        <span class="status-pill {{ $student->category === 'Slow Learner' ? 'bg-red-500/20 text-red-100' : ($student->category === 'Advanced Learner' ? 'bg-emerald-500/20 text-emerald-100' : 'bg-sky-500/20 text-sky-100') }}">{{ $student->category }}</span>
                                    </div>

                                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-3">
                                            <p class="text-xs text-slate-400">Attendance</p>
                                            <b class="mt-1 block text-lg">{{ round($student->avg_attendance) }}%</b>
                                        </div>
                                        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-3">
                                            <p class="text-xs text-slate-400">Marks</p>
                                            <b class="mt-1 block text-lg">{{ round($student->avg_marks) }}%</b>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-xs font-black uppercase tracking-[0.18em] text-[#CCD0CF] opacity-70 transition group-hover:opacity-100">Open academic record</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No student records are available yet. Admin enrollment will populate this section.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('assignments.store') }}" class="glass-card">
                @csrf
                <h2 class="mb-5 text-xl font-black">Upload Assignment</h2>
                <p class="mb-4 text-sm text-slate-400">Your subjects: {{ implode(', ', $stats['teacher_subjects']) }}</p>
                <div class="space-y-3">
                    <input name="title" class="form-input-glass" placeholder="Assignment title" required>
                    <select name="subject" class="form-input-glass" required>
                        <option value="">Select subject</option>
                        @foreach($stats['teacher_subjects'] as $subject)
                            <option value="{{ $subject }}">{{ $subject }}</option>
                        @endforeach
                    </select>
                    <input name="due_date" type="date" class="form-input-glass">
                    <input name="resource_url" class="form-input-glass" placeholder="Notes or file URL">
                    <textarea name="description" class="form-input-glass" placeholder="Instructions"></textarea>
                    <button class="btn-primary w-full">Publish</button>
                </div>
            </form>

            <form method="POST" action="{{ route('tasks.store') }}" class="glass-card">
                @csrf
                <h2 class="mb-5 text-xl font-black">Assign Daily Task</h2>
                <div class="space-y-3">
                    <select name="student_id" class="form-input-glass" required>
                        <option value="">Choose student</option>
                        @foreach($stats['all_students'] as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                        @endforeach
                    </select>
                    <input name="title" class="form-input-glass" placeholder="Task title" required>
                    <select name="subject" class="form-input-glass">
                        <option value="">Select subject</option>
                        @foreach($stats['teacher_subjects'] as $subject)
                            <option value="{{ $subject }}">{{ $subject }}</option>
                        @endforeach
                    </select>
                    <input name="due_date" type="date" class="form-input-glass">
                    <textarea name="description" class="form-input-glass" placeholder="Task detail"></textarea>
                    <button class="btn-primary w-full">Assign Task</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const subjectCtx = document.getElementById('subjectChart');
            const teacherChartText = document.body.classList.contains('light-mode') ? '#06141B' : '#CCD0CF';
            const teacherChartGrid = document.body.classList.contains('light-mode') ? 'rgba(74,92,106,.24)' : 'rgba(155,168,171,.18)';
            new Chart(subjectCtx, {
                type: 'line',
                data: {
                    labels: @json($stats['subject_labels']),
                    datasets: [{
                        label: 'Average marks',
                        data: @json($stats['subject_values']),
                        borderColor: '#9BA8AB',
                        backgroundColor: 'rgba(155,168,171,.24)',
                        fill: true,
                        tension: .42,
                        borderWidth: 4
                    }]
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 100, grid: { color: teacherChartGrid }, ticks: { color: teacherChartText, font: { weight: '800' } } }, x: { ticks: { color: teacherChartText, font: { weight: '800' } } } } }
            });
        </script>
    @endpush
</x-app-layout>
