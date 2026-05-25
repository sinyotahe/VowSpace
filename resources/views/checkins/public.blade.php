<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check-in {{ $invitation->groom_name }} & {{ $invitation->bride_name }}</title>
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-rose-50 via-white to-pink-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8 text-center" x-data="checkinForm()">
            <div class="mb-6">
                <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</h1>
                <p class="text-gray-500 mt-1 text-sm">Scan QR check-in</p>
            </div>

            <template x-if="!submitted">
                <form x-on:submit.prevent="submit">
                    <div class="space-y-4 text-left">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" x-model="guest_name" required
                                class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                :class="errors.guest_name ? 'border-red-300 bg-red-50' : 'border-gray-300'"
                                placeholder="Masukkan nama Anda">
                            <p x-show="errors.guest_name" x-text="errors.guest_name" class="text-xs text-red-500 mt-1"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" x-model="phone"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                placeholder="Opsional">
                        </div>
                    </div>

                    <button type="submit" :disabled="loading"
                        class="mt-6 w-full px-6 py-3 bg-rose-500 hover:bg-rose-600 disabled:bg-rose-300 text-white font-semibold rounded-lg transition-colors duration-150"
                        x-text="loading ? 'Memproses...' : 'Check-in'">
                    </button>

                    <p x-show="error" x-text="error" class="text-sm text-red-500 mt-3"></p>
                </form>
            </template>

            <template x-if="submitted">
                <div class="py-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-900" x-text="successMessage"></p>
                </div>
            </template>
        </div>
    </div>

    <script>
        function checkinForm() {
            return {
                guest_name: '',
                phone: '',
                loading: false,
                submitted: false,
                successMessage: '',
                error: '',
                errors: {},
                submit() {
                    this.loading = true;
                    this.error = '';
                    this.errors = {};

                    fetch('{{ route('checkins.public.store', $invitation) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            guest_name: this.guest_name,
                            phone: this.phone,
                        }),
                    })
                    .then(r => r.json().then(data => ({ status: r.status, data })))
                    .then(({ status, data }) => {
                        if (status === 422) {
                            this.errors = data.errors || {};
                            this.error = data.message;
                        } else {
                            this.successMessage = data.message;
                            this.submitted = true;
                        }
                    })
                    .catch(() => {
                        this.error = 'Terjadi kesalahan. Silakan coba lagi.';
                    })
                    .finally(() => {
                        this.loading = false;
                    });
                },
            };
        }
    </script>
</body>
</html>
