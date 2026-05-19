<x-app-layout>
    @section('header_title', 'Admin Dashboard')

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Users', $stats['total_users'], 'users'],
            ['Teachers', $stats['total_teachers'], 'teacher'],
            ['Students', $stats['total_students'], 'student'],
            ['Slow Learners', $stats['slow_learners'], 'alert'],
        ] as $card)
            <div class="glass-card">
                <div class="metric-icon mb-5"><x-ui-icon :name="$card[2]" /></div>
                <p class="text-sm text-slate-400">{{ $card[0] }}</p>
                <h3 class="mt-2 text-3xl font-black">{{ $card[1] }}</h3>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1fr_1fr]">
        <div class="glass-card">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-xl font-black">Learner Distribution</h2>
                <a href="{{ route('admin.reports.download') }}" class="btn-primary py-2">Download CSV</a>
            </div>
            <canvas id="categoryChart" height="140"></canvas>
        </div>
        <div class="glass-card">
            <h2 class="text-xl font-black">System Activity</h2>
            <div class="mt-5 space-y-3">
                @forelse($stats['activities'] as $activity)
                    <div class="rounded-2xl bg-white/5 p-4">
                        <b>{{ $activity->action }}</b>
                        <p class="text-sm text-slate-400">{{ $activity->description }}</p>
                    </div>
                @empty
                    <p class="rounded-2xl bg-white/5 p-5 text-sm text-slate-400">No activity logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-8">
        <div class="glass-card">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-xl font-black">Recent Users</h2>
                <a class="btn-ghost py-2" href="{{ route('admin.users') }}">Manage Users</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400"><tr class="border-b border-white/10"><th class="py-3">Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($stats['all_users'] as $user)
                            <tr>
                                <td class="py-4 font-bold">{{ $user->name }}</td>
                                <td class="text-slate-400">{{ $user->email }}</td>
                                <td><span class="status-pill bg-white/10">{{ $user->role }}</span></td>
                                <td class="text-slate-400">{{ $user->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const adminChartText = document.body.classList.contains('light-mode') ? '#06141B' : '#CCD0CF';
            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($stats['category_labels']),
                    datasets: [{ data: @json($stats['category_values']), backgroundColor: ['#253745', '#4A5C6A', '#9BA8AB'], borderWidth: 0 }]
                },
                options: { cutout: '68%', plugins: { legend: { labels: { color: adminChartText, font: { weight: '800' } } } } }
            });
        </script>
    @endpush
</x-app-layout>
