<x-app-layout>
    @section('header_title', 'Enroll Student')
    <form action="{{ route('students.store') }}" method="POST" class="glass-card mx-auto max-w-3xl">
        @csrf
        <h2 class="mb-6 text-2xl font-black">Student Registration</h2>
        <p class="mb-6 text-sm leading-6 text-slate-400">
            Add the academic details only. The system will create a student username and temporary password for first login.
        </p>
        <div class="grid gap-4 md:grid-cols-2">
            <input name="name" class="form-input-glass" placeholder="Full name" required>
            <input name="email" type="email" class="form-input-glass" placeholder="Email address (optional)">
            <input name="student_code" class="form-input-glass" placeholder="Student code (auto if blank)">
            <select name="class" class="form-input-glass" required>
                <option value="">Select class</option>
                @foreach($classes as $class)
                    <option value="{{ $class }}" @selected(old('class') === $class)>{{ $class }}</option>
                @endforeach
            </select>
            <input name="phone" class="form-input-glass" placeholder="Phone">
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <button class="btn-primary">Complete Enrollment</button>
            <a href="{{ route('students.index') }}" class="btn-ghost">Cancel</a>
        </div>
        <p class="mt-4 text-sm text-slate-400">No shared default password is used. A unique temporary password is generated after saving.</p>
    </form>
</x-app-layout>
