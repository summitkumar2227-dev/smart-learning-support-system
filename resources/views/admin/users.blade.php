<x-app-layout>
    @section('header_title', 'User Management')

    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.4fr]">
        <form method="POST" action="{{ route('admin.users.store') }}" class="glass-card">
            @csrf
            @if(session('staff_credentials'))
                @php($staff = session('staff_credentials'))
                <div class="mb-5 rounded-[1.25rem] border border-[#CCD0CF]/20 bg-[#CCD0CF]/10 p-4">
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Generated staff login</p>
                    <h3 class="mt-2 font-black">{{ $staff['name'] }} · {{ ucfirst($staff['role']) }}</h3>
                    <div class="mt-3 grid gap-2 text-sm">
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Username</span><b>{{ $staff['username'] }}</b></div>
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Password</span><b>{{ $staff['password'] }}</b></div>
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Email</span><b>{{ $staff['email'] }}</b></div>
                        <div class="rounded-2xl bg-white/5 p-3"><span class="block text-slate-400">Subjects</span><b>{{ implode(', ', $staff['subjects'] ?? []) }}</b></div>
                    </div>
                </div>
            @endif
            <h2 class="mb-2 text-xl font-black">Create Teacher ID</h2>
            <p class="mb-5 text-sm leading-6 text-slate-400">Only the main admin ID exists for administration. Teachers and students receive issued school IDs from here.</p>
            <div class="space-y-3">
                <input name="name" class="form-input-glass" placeholder="Full name" required>
                <input name="email" type="email" class="form-input-glass" placeholder="Email" required>
                <input name="password" type="text" class="form-input-glass" placeholder="Password (blank = Teacher@123)">
                <label class="text-sm font-black text-slate-300">Teaching Subjects</label>
                <select name="subjects[]" class="form-input-glass min-h-40" multiple required>
                    @foreach(\App\Support\SchoolCatalog::subjects() as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400">Hold Ctrl to select more than one subject.</p>
                <select name="role" class="form-input-glass" required>
                    <option value="teacher">Teacher</option>
                </select>
                <button class="btn-primary w-full">Create Teacher ID</button>
                <a href="{{ route('students.create') }}" class="btn-ghost w-full">Add Student Instead</a>
            </div>
        </form>

        <div class="glass-card">
            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <h2 class="text-xl font-black">All Users</h2>
                <form method="GET"><input name="search" value="{{ request('search') }}" class="form-input-glass" placeholder="Search users"></form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400"><tr class="border-b border-white/10"><th class="py-3">Name</th><th>Email</th><th>Username</th><th>Role</th><th>Subjects</th><th></th></tr></thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($users as $user)
                            <tr>
                                <td class="py-4 font-bold">{{ $user->name }}</td>
                                <td class="text-slate-400">{{ $user->email }}</td>
                                <td class="text-slate-400">{{ $user->username ?: 'Email login' }}</td>
                                <td><span class="status-pill bg-white/10">{{ $user->role }}</span></td>
                                <td class="max-w-56 text-xs text-slate-400">{{ $user->subjects ? implode(', ', $user->subjects) : '-' }}</td>
                                <td class="text-right">
                                    @if($user->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-300 hover:text-red-100">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
