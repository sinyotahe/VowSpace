<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('guests.index', $invitation) }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Import Tamu dari CSV') }}</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
            <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl">
                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                <div>
                    <p class="text-sm font-medium text-blue-700">Import daftar tamu dari file CSV</p>
                    <p class="text-xs text-blue-600">Format: Nama, Telepon, Grup, Kategori, Catatan</p>
                </div>
            </div>

            <form action="{{ route('guests.import.store', $invitation) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-rose-300 transition-colors duration-150 cursor-pointer">
                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    <p class="text-sm text-gray-500">Drag & drop file CSV di sini atau klik untuk upload</p>
                    <p class="text-xs text-gray-400 mt-1">Hanya file .csv, maksimal 2MB</p>
                    <input type="file" name="csv_file" accept=".csv" class="hidden" required>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <h4 class="text-sm font-semibold text-gray-900 mb-2">Contoh Format CSV</h4>
                    <pre class="text-xs text-gray-600 bg-white p-3 rounded-lg border border-gray-200 overflow-x-auto">Nama,Telepon,Grup,Kategori,Catatan
Agus Wijaya,081234567890,Keluarga,Dewasa,
Bella Putri,081234567891,Sahabat,Dewasa,+1 Anak</pre>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                        Upload & Import
                    </button>
                    <a href="{{ route('guests.index', $invitation) }}" class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
