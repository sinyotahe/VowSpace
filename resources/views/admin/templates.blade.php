<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Review Template') }}</h2>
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
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Designer</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Kategori</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Status</th>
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
                            <td class="px-6 py-4 text-sm text-gray-600 hidden sm:table-cell">
                                {{ $tpl->creator?->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 hidden md:table-cell">{{ $tpl->category }}</td>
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
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($tpl->status === 'pending')
                                        <form action="{{ route('admin.templates.approve', $tpl) }}" method="POST" class="inline">
                                            @csrf @method('PUT')
                                            <button type="submit" class="text-xs font-medium text-green-600 hover:text-green-700">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.templates.reject', $tpl) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Tolak template ini?')">
                                            @csrf @method('PUT')
                                            <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700">Tolak</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('templates.preview', $tpl) }}" class="text-xs font-medium text-gray-600 hover:text-gray-700">Preview</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">
                                Belum ada template.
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
