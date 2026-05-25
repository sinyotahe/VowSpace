<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Template Saya') }}</h2>
            <a href="{{ route('designer.templates.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Template
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Template</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Kategori</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Dibuat</th>
                        <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($templates as $tpl)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br {{ $tpl->preview_color ?? 'from-gray-300 to-gray-400' }} shrink-0"></div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $tpl->name }}</p>
                                        @if($tpl->is_premium)
                                            <span class="text-xs font-medium text-amber-600">Premium</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 hidden sm:table-cell">{{ $tpl->category }}</td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                @if($tpl->status === 'approved')
                                    <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Approved</span>
                                @elseif($tpl->status === 'pending')
                                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Pending</span>
                                @elseif($tpl->status === 'rejected')
                                    <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Rejected</span>
                                @else
                                    <span class="text-xs font-medium text-gray-600 bg-gray-50 px-2 py-0.5 rounded-full">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 hidden lg:table-cell">{{ $tpl->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('designer.templates.builder', $tpl) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Build</a>
                                    <a href="{{ route('designer.templates.edit', $tpl) }}" class="text-xs font-medium text-rose-600 hover:text-rose-700">Edit</a>
                                    @if($tpl->status === 'approved')
                                        <a href="{{ route('templates.preview', $tpl) }}" class="text-xs font-medium text-gray-600 hover:text-gray-700">Lihat</a>
                                    @endif
                                    <form action="{{ route('designer.templates.destroy', $tpl) }}" method="POST" onsubmit="return confirm('Hapus template ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">
                                Belum ada template. <a href="{{ route('designer.templates.create') }}" class="text-rose-600 font-medium">Buat sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $templates->links() }}
        </div>
    </div>
</x-app-layout>
