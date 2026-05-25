<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Admin Dashboard') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Users</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Undangan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_invitations'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Published</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['published_invitations'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_payments'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Visits</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_visits'] }}</p>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">User Terbaru</h3>
                <a href="{{ route('admin.users') }}" class="text-xs font-medium text-rose-600 hover:text-rose-700">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($recent_users as $user)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center">
                                <span class="text-xs font-semibold text-rose-600">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
@if($user->isAdmin())
    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Admin</span>
@elseif($user->isDesigner())
    <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Designer</span>
@endif
                            <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Invitations -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">Undangan Terbaru</h3>
                <a href="{{ route('admin.invitations') }}" class="text-xs font-medium text-rose-600 hover:text-rose-700">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($recent_invitations as $invitation)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
                            <p class="text-xs text-gray-500">{{ $invitation->user->name }} · {{ $invitation->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $invitation->status === 'published' ? 'bg-emerald-50 text-emerald-600' : ($invitation->status === 'draft' ? 'bg-gray-100 text-gray-600' : 'bg-red-50 text-red-600') }}">
                                {{ $invitation->status }}
                            </span>
                            <a href="{{ route('admin.invitations.show', $invitation) }}" class="text-xs text-rose-600 hover:text-rose-700 font-medium">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
