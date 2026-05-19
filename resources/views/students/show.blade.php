<x-app-layout>
    @section('header_title', 'Student Profile')

    <div class="grid gap-6 xl:grid-cols-[0.75fr_1.4fr]">
        <div class="space-y-6">
            <div class="glass-card text-center">
                <div class="purple-gradient mx-auto flex h-24 w-24 items-center justify-center rounded-[1.5rem] text-3xl font-black">{{ strtoupper(substr($student->user->name, 0, 2)) }}</div>
                <h2 class="mt-5 text-2xl font-black">{{ $student->user->name }}</h2>
                <p class="text-sm text-slate-400">{{ $student->student_code }} - {{ $student->class }}</p>
                <span class="status-pill mt-4 inline-flex {{ $student->category === 'Slow Learner' ? 'bg-red-500/20 text-red-200' : ($student->category === 'Advanced Learner' ? 'bg-emerald-500/20 text-emerald-200' : 'bg-blue-500/20 text-blue-200') }}">{{ $student->category }}</span>
                @if(Auth::user()->isAdmin())
                    <div class="mt-6 flex justify-center gap-3">
                        <a href="{{ route('students.edit', $student) }}" class="btn-ghost py-2">Edit</a>
                        <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-ghost py-2 text-red-200">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="glass-card">
                <h3 class="mb-4 text-lg font-black">Profile Signals</h3>
                @foreach([['Attendance', $student->avg_attendance], ['Marks', $student->avg_marks], ['Quiz', $student->avg_quiz], ['Assignments', $student->assignment_completion]] as $metric)
                    <div class="mb-4">
                        <div class="mb-2 flex justify-between text-sm"><span class="text-slate-400">{{ $metric[0] }}</span><b>{{ round($metric[1]) }}%</b></div>
                        <div class="h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full purple-gradient" style="width: {{ min(100, $metric[1]) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            <form action="{{ route('performance.store', $student) }}" method="POST" class="glass-card">
                @csrf
                <h2 class="mb-5 text-xl font-black">Add Performance Record</h2>
                <div class="grid gap-3 md:grid-cols-3">
                    <select name="subject" class="form-input-glass" required>
                        <option value="">Select subject</option>
                        @foreach(\App\Support\SchoolCatalog::subjectsFor(Auth::user()) as $subject)
                            <option value="{{ $subject }}">{{ $subject }}</option>
                        @endforeach
                    </select>
                    <input name="term" class="form-input-glass" placeholder="Term" value="Monthly Assessment" required>
                    <input name="attendance" type="number" min="0" max="100" class="form-input-glass" placeholder="Attendance %" required>
                    <input name="marks" type="number" min="0" max="100" class="form-input-glass" placeholder="Exam marks %" required>
                    <input name="quiz_score" type="number" min="0" max="100" class="form-input-glass" placeholder="Quiz score %" required>
                    <input name="assignment_score" type="number" min="0" max="100" class="form-input-glass" placeholder="Assignment completion %" required>
                </div>
                <button class="btn-primary mt-4">Analyze and Save</button>
            </form>

            <div class="glass-card">
                <h2 class="mb-5 text-xl font-black">Academic History</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-slate-400"><tr class="border-b border-white/10"><th class="py-3">Subject</th><th>Marks</th><th>Attendance</th><th>Quiz</th><th>Assignments</th><th>Term</th></tr></thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($student->performances->sortByDesc('created_at') as $record)
                                <tr>
                                    <td class="py-4 font-bold">{{ $record->subject }}</td>
                                    <td>{{ $record->marks }}%</td>
                                    <td>{{ $record->attendance }}%</td>
                                    <td>{{ $record->quiz_score }}%</td>
                                    <td>{{ $record->assignment_score }}%</td>
                                    <td class="text-slate-400">{{ $record->term }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-slate-500">No records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-card">
                <h2 class="mb-5 text-xl font-black">Remedial Plans</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    @forelse($student->remedialPlans as $plan)
                        <div class="rounded-2xl bg-white/5 p-4">
                            <b>{{ $plan->subject }}</b>
                            <p class="mt-2 text-sm text-slate-400">{{ $plan->recommendations }}</p>
                            <span class="status-pill mt-3 inline-flex bg-yellow-500/20 text-yellow-200">{{ $plan->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No remedial plans yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
