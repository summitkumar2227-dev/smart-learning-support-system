<x-app-layout>
    @section('header_title', 'Remedial Support')

    @if(! Auth::user()->isStudent())
        <form method="POST" action="{{ route('remedial.store') }}" class="glass-card mb-8">
            @csrf
            <h2 class="mb-5 text-xl font-black">Upload Remedial Notes</h2>
            <div class="grid gap-3 md:grid-cols-3">
                <select name="student_id" class="form-input-glass" required>
                    <option value="">Choose student</option>
                    @foreach(\App\Models\Student::with('user')->get() as $student)
                        <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                    @endforeach
                </select>
                <input name="subject" class="form-input-glass" placeholder="Subject" required>
                <select name="status" class="form-input-glass"><option>Pending</option><option>In Progress</option><option>Completed</option></select>
                <input name="resources" class="form-input-glass md:col-span-3" placeholder="Recommended notes/resource URL">
                <textarea name="weaknesses" class="form-input-glass md:col-span-3" placeholder="Weaknesses observed"></textarea>
                <textarea name="recommendations" class="form-input-glass md:col-span-3" placeholder="Teacher recommendations" required></textarea>
            </div>
            <button class="btn-primary mt-4">Save Remedial Note</button>
        </form>
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        @forelse($plans as $plan)
            <div class="glass-card">
                <div class="mb-5 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-black">{{ $plan->student->user->name }}</h3>
                        <p class="text-sm text-slate-400">{{ $plan->subject }} - {{ $plan->student->student_code }}</p>
                    </div>
                    <span class="status-pill bg-yellow-500/20 text-yellow-200">{{ $plan->status }}</span>
                </div>
                <p class="rounded-2xl bg-white/5 p-4 text-sm text-slate-300">{{ $plan->weaknesses }}</p>
                <p class="mt-4 text-sm leading-6 text-slate-400">{{ $plan->recommendations }}</p>
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    @if($plan->resources)
                        <a href="{{ $plan->resources }}" target="_blank" class="text-sm font-bold text-purple-200 hover:text-white">Open resources</a>
                    @endif
                    @if(! Auth::user()->isStudent())
                        <form method="POST" action="{{ route('remedial.update', $plan) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-input-glass">
                                @foreach(['Pending', 'In Progress', 'Completed'] as $status)
                                    <option @selected($plan->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button class="btn-primary py-2">Update</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="glass-card text-center md:col-span-2">
                <h2 class="text-2xl font-black">No remedial plans yet</h2>
                <p class="mt-2 text-slate-400">Slow learner plans will appear after performance analysis or manual upload.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
