<x-app-layout>
    @section('header_title', 'Student Dashboard')

    <div class="grid gap-6 lg:grid-cols-[0.85fr_1.35fr]">
        <div class="space-y-6">
            <div class="glass-card text-center">
                <div class="purple-gradient mx-auto flex h-24 w-24 items-center justify-center rounded-[1.5rem] text-3xl font-black">{{ strtoupper(substr($student->user->name, 0, 2)) }}</div>
                <h2 class="mt-5 text-2xl font-black">{{ $student->user->name }}</h2>
                <p class="text-sm text-slate-400">{{ $student->student_code }} - {{ $student->class }}</p>
                <span class="status-pill mt-5 inline-flex {{ $student->category === 'Slow Learner' ? 'bg-red-500/20 text-red-200' : ($student->category === 'Advanced Learner' ? 'bg-emerald-500/20 text-emerald-200' : 'bg-blue-500/20 text-blue-200') }}">{{ $student->category }}</span>
            </div>
            <div class="glass-card">
                <h3 class="mb-5 text-lg font-black">Improvement Metrics</h3>
                @foreach([['Attendance', $student->avg_attendance, 'bg-emerald-400'], ['Marks', $student->avg_marks, 'bg-purple-400'], ['Quiz', $student->avg_quiz, 'bg-cyan-400'], ['Assignments', $student->assignment_completion, 'bg-fuchsia-400']] as $metric)
                    <div class="mb-4">
                        <div class="mb-2 flex justify-between text-sm"><span class="text-slate-400">{{ $metric[0] }}</span><b>{{ round($metric[1]) }}%</b></div>
                        <div class="h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full {{ $metric[2] }}" style="width: {{ min(100, $metric[1]) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="glass-card">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-xl font-black">Progress History</h2>
                <span class="text-sm text-purple-200">{{ $student->performances->count() }} records</span>
            </div>
            <canvas id="studentChart" height="145"></canvas>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="glass-card">
            <h2 class="text-xl font-black">Weak Subjects</h2>
            <div class="mt-5 space-y-3">
                @forelse($student->performances->filter(fn($p) => $p->marks < 40 || $p->quiz_score < 40 || $p->assignment_score < 50) as $record)
                    <div class="rounded-2xl border border-red-400/20 bg-red-500/10 p-4">
                        <b>{{ $record->subject }}</b>
                        <p class="text-sm text-slate-400">Marks {{ $record->marks }}%, quiz {{ $record->quiz_score }}%, assignments {{ $record->assignment_score }}%</p>
                    </div>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No weak subjects detected. Keep going.</p>
                @endforelse
            </div>
        </div>

        <div class="glass-card">
            <h2 class="text-xl font-black">AI Learning Suggestions</h2>
            <div class="mt-5 space-y-3">
                @foreach($student->suggestions() as $suggestion)
                    <p class="rounded-2xl border border-purple-400/20 bg-purple-500/10 p-4 text-sm leading-6">{{ $suggestion }}</p>
                @endforeach
            </div>
        </div>

        <div class="glass-card">
            <h2 class="text-xl font-black">Daily Tasks</h2>
            <div class="mt-5 space-y-3">
                @forelse($student->tasks as $task)
                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="rounded-2xl bg-white/5 p-4">
                        @csrf
                        @method('PATCH')
                        <b>{{ $task->title }}</b>
                        <p class="mb-3 text-xs text-slate-400">{{ $task->subject }} @if($task->due_date) - Due {{ $task->due_date->format('M d') }} @endif</p>
                        <input name="progress" type="number" min="0" max="100" value="{{ $task->progress }}" class="form-input-glass mb-2">
                        <select name="status" class="form-input-glass mb-3">
                            @foreach(['Pending', 'In Progress', 'Completed'] as $status)
                                <option @selected($task->status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        <button class="btn-primary w-full py-2">Update</button>
                    </form>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No daily tasks yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="glass-card">
            <h2 class="text-xl font-black">Recommended Notes</h2>
            <div class="mt-5 space-y-3">
                @forelse($student->remedialPlans as $plan)
                    <a class="block rounded-2xl bg-white/5 p-4 hover:bg-white/10" href="{{ $plan->resources ?: '#' }}" target="_blank">
                        <b>{{ $plan->subject }}</b>
                        <p class="text-sm text-slate-400">{{ $plan->recommendations }}</p>
                    </a>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No remedial notes assigned.</p>
                @endforelse
            </div>
        </div>
        <div class="glass-card">
            <h2 class="text-xl font-black">Current Assignments</h2>
            <div class="mt-5 space-y-3">
                @foreach($assignments as $assignment)
                    <div class="rounded-2xl bg-white/5 p-4">
                        <b>{{ $assignment->title }}</b>
                        <p class="text-sm text-slate-400">{{ $assignment->subject }} @if($assignment->due_date) - Due {{ $assignment->due_date->format('M d') }} @endif</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const studentChartText = document.body.classList.contains('light-mode') ? '#06141B' : '#CCD0CF';
            const studentChartGrid = document.body.classList.contains('light-mode') ? 'rgba(74,92,106,.24)' : 'rgba(155,168,171,.18)';
            new Chart(document.getElementById('studentChart'), {
                type: 'radar',
                data: {
                    labels: @json($student->performances->pluck('subject')),
                    datasets: [
                        { label: 'Marks', data: @json($student->performances->pluck('marks')), borderColor: '#9BA8AB', backgroundColor: 'rgba(155,168,171,.22)' },
                        { label: 'Quiz', data: @json($student->performances->pluck('quiz_score')), borderColor: '#4A5C6A', backgroundColor: 'rgba(74,92,106,.14)' }
                    ]
                },
                options: { scales: { r: { min: 0, max: 100, grid: { color: studentChartGrid }, angleLines: { color: studentChartGrid }, pointLabels: { color: studentChartText, font: { weight: '800' } }, ticks: { display: false } } } }
            });
        </script>
    @endpush
</x-app-layout>
