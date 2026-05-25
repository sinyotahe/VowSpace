@props([
    'name' => 'confirm',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin?',
    'confirmText' => 'Ya',
    'cancelText' => 'Batal',
    'maxWidth' => 'sm',
])

<x-modal :name="$name" :maxWidth="$maxWidth">
    <div class="p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $message }}</p>
            </div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" @click="$dispatch('close-modal', '{{ $name }}')"
                    class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                {{ $cancelText }}
            </button>
            <button type="button" @click="$dispatch('confirm:{{ $name }}', true); $dispatch('close-modal', '{{ $name }}')"
                    class="px-4 py-2 text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition-colors">
                {{ $confirmText }}
            </button>
        </div>
    </div>
</x-modal>
