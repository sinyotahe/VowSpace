<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.invitations') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</h2>
                <p class="text-sm text-gray-500">Milik: {{ $invitation->user->name }} ({{ $invitation->user->email }})</p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Info Undangan</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Mempelai Pria</dt>
                        <dd class="font-medium text-gray-900">{{ $invitation->groom_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Mempelai Wanita</dt>
                        <dd class="font-medium text-gray-900">{{ $invitation->bride_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal</dt>
                        <dd class="font-medium text-gray-900">{{ $invitation->wedding_date?->format('d M Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Template</dt>
                        <dd class="font-medium text-gray-900">{{ $invitation->template->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd><span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $invitation->status === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-600' }}">{{ $invitation->status }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Slug</dt>
                        <dd class="font-medium text-gray-900 font-mono text-xs">{{ $invitation->slug }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Tamu ({{ $invitation->guests->count() }})</h3>
                @if($invitation->guests->count())
                    <div class="divide-y divide-gray-100">
                        @foreach($invitation->guests as $guest)
                            <div class="py-2 flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-900">{{ $guest->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $guest->phone ?? '-' }}</p>
                                </div>
                                <span class="text-xs {{ $guest->is_attending ? 'text-emerald-600' : 'text-gray-400' }}">
                                    {{ $guest->is_attending ? 'Hadir' : 'Belum respon' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400">Belum ada tamu.</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Link Undangan</h3>
                <a href="{{ route('invitations.show', $invitation) }}" target="_blank"
                   class="text-sm text-rose-600 hover:text-rose-700 break-all">{{ route('invitations.show', $invitation) }}</a>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Gallery ({{ $invitation->galleries->count() }})</h3>
                <div class="grid grid-cols-3 gap-2">
                    @forelse($invitation->galleries as $gallery)
                        <img src="{{ $gallery->getFirstMediaUrl('gallery_images', 'thumb') ?: $gallery->getFirstMediaUrl('gallery_images') }}" class="w-full aspect-square object-cover rounded-lg">
                    @empty
                        <p class="text-sm text-gray-400 col-span-3">Tidak ada foto.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
