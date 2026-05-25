<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('invitations.edit', $invitation) }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Analytics') }}</h2>
                <p class="text-sm text-gray-500">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Pengunjung</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalVisits) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Pengunjung Unik</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($uniqueVisitors) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Undangan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $invitation->guests->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total RSVP</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $invitation->rsvps->count() }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Kunjungan 30 Hari Terakhir</h3>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs text-gray-400">Live</span>
                </div>
            </div>
            <div class="h-48 md:h-56">
                <canvas id="visitChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Perangkat</h3>
                @php
                    $totalDevice = max($deviceStats->sum(), 1);
                @endphp
                @if($deviceStats->isNotEmpty())
                    @foreach($deviceStats as $device => $count)
                        @php $pct = round(($count / $totalDevice) * 100); @endphp
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">{{ ucfirst($device) ?: 'Unknown' }}</span>
                                <span class="font-semibold text-gray-900">{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-rose-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada data</p>
                @endif
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sumber Trafik</h3>
                @php
                    $totalSource = max($trafficSources->sum(), 1);
                @endphp
                @if($trafficSources->isNotEmpty())
                    @foreach($trafficSources as $source => $count)
                        @php $pct = round(($count / $totalSource) * 100); @endphp
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">{{ $source === 'direct' ? 'Direct Link' : $source }}</span>
                                <span class="font-semibold text-gray-900">{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada data</p>
                @endif
            </div>
        </div>

        <!-- RSVP Breakdown -->
        @if($invitation->rsvps->count())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Rekapitulasi RSVP</h3>
                @php
                    $attending = $invitation->rsvps->where('status', 'attending')->count();
                    $notAttending = $invitation->rsvps->where('status', 'not_attending')->count();
                    $totalGuests = $invitation->rsvps->sum('guest_count');
                    $totalRsvp = max($attending + $notAttending, 1);
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-emerald-50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-emerald-600">{{ $attending }}</p>
                        <p class="text-xs text-emerald-700 mt-1">Hadir</p>
                    </div>
                    <div class="bg-red-50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-red-600">{{ $notAttending }}</p>
                        <p class="text-xs text-red-700 mt-1">Tidak Hadir</p>
                    </div>
                    <div class="bg-rose-50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-rose-600">{{ $totalGuests }}</p>
                        <p class="text-xs text-rose-700 mt-1">Total Tamu</p>
                    </div>
                    <div class="bg-blue-50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-blue-600">{{ round(($attending / $totalRsvp) * 100) }}%</p>
                        <p class="text-xs text-blue-700 mt-1">Konfirmasi Hadir</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        const dates = {!! json_encode($dailyVisits->keys()->toArray()) !!};
        const counts = {!! json_encode($dailyVisits->values()->toArray()) !!};

        const ctx = document.getElementById('visitChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dates.map(d => {
                    const parts = d.split('-');
                    return parts[2] + '/' + parts[1];
                }),
                datasets: [{
                    label: 'Kunjungan',
                    data: counts,
                    backgroundColor: 'rgba(225, 29, 72, 0.15)',
                    borderColor: 'rgba(225, 29, 72, 0.8)',
                    borderWidth: 1,
                    borderRadius: 4,
                    hoverBackgroundColor: 'rgba(225, 29, 72, 0.3)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 10,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#9ca3af',
                            font: { size: 11 },
                        },
                        grid: { color: '#f3f4f6' }
                    },
                    x: {
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 10 },
                            maxRotation: 45,
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        // Real-time polling every 30 seconds
        setInterval(() => {
            fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.text())
                .then(html => {
                    // Simple refresh approach for now
                    location.reload();
                })
                .catch(() => {});
        }, 30000);
    </script>
    @endpush
</x-app-layout>
