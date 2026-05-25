<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $stats = [
            ['label' => 'Total Undangan', 'value' => $totalInvitations, 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'color' => 'rose'],
            ['label' => 'Total Pengunjung', 'value' => number_format($totalVisitors), 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z', 'color' => 'blue'],
            ['label' => 'Total RSVP', 'value' => $totalRsvps, 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'emerald'],
            ['label' => 'Ucapan', 'value' => $totalWishes, 'icon' => 'M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z', 'color' => 'amber'],
        ];
    @endphp

    <div class="space-y-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($stats as $stat)
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stat['value'] }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-{{ $stat['color'] }}-50 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm sm:text-lg font-semibold text-gray-900">Undangan Terbaru</h3>
                <a href="{{ route('invitations.index') }}" class="text-sm font-medium text-rose-600 hover:text-rose-700">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($invitations as $invitation)
                    <div class="px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                                <span class="text-sm font-semibold text-gray-600">{{ substr($invitation->groom_name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
                                <p class="text-xs text-gray-500">{{ $invitation->wedding_date?->format('d M Y') ?? 'Tanggal belum diatur' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $invitation->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ ucfirst($invitation->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada undangan.</p>
                        <a href="{{ route('invitations.create') }}" class="text-sm font-medium text-rose-600 hover:text-rose-700 mt-2 inline-block">Buat undangan sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('invitations.create') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:border-rose-200 hover:shadow-md transition-all duration-150">
                <div class="w-10 h-10 rounded-lg bg-rose-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Buat Undangan Baru</p>
                    <p class="text-xs text-gray-500">Mulai buat undangan digital</p>
                </div>
            </a>
            <a href="{{ route('templates.index') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:border-rose-200 hover:shadow-md transition-all duration-150">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Lihat Template</p>
                    <p class="text-xs text-gray-500">Pilih template untuk undangan</p>
                </div>
            </a>
            <a href="{{ route('subscription.plans') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:border-rose-200 hover:shadow-md transition-all duration-150">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Langganan</p>
                    <p class="text-xs text-gray-500">Lihat paket dan harga</p>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>
