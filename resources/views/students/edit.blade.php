<x-app-layout>
    @section('header_title', 'Edit Student')
    <form action="{{ route('students.update', $student) }}" method="POST" class="glass-card mx-auto max-w-3xl">
        @csrf
        @method('PUT')
        <h2 class="mb-6 text-2xl font-black">Update Student Profile</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <input name="name" value="{{ old('name', $student->user->name) }}" class="form-input-glass" required>
            <input name="email" type="email" value="{{ old('email', $student->user->email) }}" class="form-input-glass">
            <input name="student_code" value="{{ old('student_code', $student->student_code) }}" class="form-input-glass" required>
            <select name="class" class="form-input-glass" required>
                @foreach($classes as $class)
                    <option value="{{ $class }}" @selected(old('class', $student->class) === $class)>{{ $class }}</option>
                @endforeach
            </select>
            <input name="phone" value="{{ old('phone', $student->phone) }}" class="form-input-glass">
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <button class="btn-primary">Save Changes</button>
            <a href="{{ route('students.show', $student) }}" class="btn-ghost">Back</a>
        </div>
    </form>
</x-app-layout>
