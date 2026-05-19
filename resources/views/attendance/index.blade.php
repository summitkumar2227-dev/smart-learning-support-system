<x-app-layout>
    @section('header_title', 'Attendance Tracking')

    <div class="grid gap-6 md:grid-cols-3">
        <div class="glass-card"><p class="text-sm text-slate-400">Overall Attendance</p><h2 class="mt-2 text-4xl font-black text-emerald-200">{{ round($students->avg('avg_attendance')) }}%</h2></div>
        <div class="glass-card"><p class="text-sm text-slate-400">Below 60%</p><h2 class="mt-2 text-4xl font-black text-red-200">{{ $students->where('avg_attendance', '<', 60)->count() }}</h2></div>
        <div class="glass-card"><p class="text-sm text-slate-400">Students</p><h2 class="mt-2 text-4xl font-black text-purple-200">{{ $students->count() }}</h2></div>
    </div>

    <form method="POST" action="{{ route('attendance.store') }}" class="glass-card mt-8">
        @csrf
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-black">Attendance Register</h2>
            <button class="btn-primary">Save Attendance</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-400"><tr class="border-b border-white/10"><th class="py-3">Student</th><th>Class</th><th>Current Rate</th><th>Update Rate</th><th>Status</th></tr></thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($students as $student)
                        <tr>
                            <td class="py-4 font-bold">{{ $student->user->name }}</td>
                            <td class="text-slate-400">{{ $student->class }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-2 w-32 overflow-hidden rounded-full bg-white/10"><div class="h-full {{ $student->avg_attendance < 60 ? 'bg-red-400' : 'bg-emerald-400' }}" style="width: {{ min(100, $student->avg_attendance) }}%"></div></div>
                                    <b>{{ round($student->avg_attendance) }}%</b>
                                </div>
                            </td>
                            <td><input name="attendance[{{ $student->id }}]" type="number" min="0" max="100" value="{{ round($student->avg_attendance) }}" class="form-input-glass w-28"></td>
                            <td><span class="status-pill {{ $student->avg_attendance < 60 ? 'bg-red-500/20 text-red-200' : 'bg-emerald-500/20 text-emerald-200' }}">{{ $student->avg_attendance < 60 ? 'Critical' : 'Good' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>
</x-app-layout>
