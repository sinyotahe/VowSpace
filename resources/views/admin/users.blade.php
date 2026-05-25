<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Kelola User') }}</h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Subdomain</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Undangan</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Admin</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Daftar</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->subdomain ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->invitations_count }}</td>
                            <td class="px-6 py-4">
                                @if($user->isAdmin())
                                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Admin</span>
                                @elseif($user->isDesigner())
                                    <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Designer</span>
                                @else
                                    <span class="text-xs text-gray-400">User</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if(!$user->isAdmin())
                                        <form action="{{ route('admin.users.toggle-designer', $user) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button type="submit" class="text-xs font-medium {{ $user->isDesigner() ? 'text-gray-500 hover:text-gray-700' : 'text-blue-600 hover:text-blue-700' }}">
                                                {{ $user->isDesigner() ? 'Revoke Designer' : 'Make Designer' }}
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="text-xs font-medium {{ $user->isAdmin() ? 'text-gray-500 hover:text-gray-700' : 'text-rose-600 hover:text-rose-700' }}">
                                            {{ $user->isAdmin() ? 'Revoke Admin' : 'Make Admin' }}
                                        </button>
                                    </form>
                                    @if(!$user->isAdmin())
                                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini? Semua undangannya juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
