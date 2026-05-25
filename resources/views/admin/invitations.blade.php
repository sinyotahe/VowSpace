<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Semua Undangan') }}</h2>
    </x-slot>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Pasangan</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Template</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Visits</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Dibuat</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($invitations as $invitation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $invitation->user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $invitation->template->name ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $invitation->status === 'published' ? 'bg-emerald-50 text-emerald-600' : ($invitation->status === 'draft' ? 'bg-gray-100 text-gray-600' : 'bg-red-50 text-red-600') }}">
                                    {{ $invitation->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $invitation->page_visits_count }}</td>
                            <td class="px-6 py-4 text-xs text-gray-500">{{ $invitation->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.invitations.show', $invitation) }}" class="text-xs font-medium text-rose-600 hover:text-rose-700">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $invitations->links() }}
        </div>
    </div>
</x-app-layout>
