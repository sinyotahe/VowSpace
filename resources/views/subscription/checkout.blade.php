<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('subscription.plans') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Checkout') }}</h2>
                <p class="text-sm text-gray-500">Paket {{ ucfirst($plan) }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-lg mx-auto text-center">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
            <div class="w-16 h-16 mx-auto rounded-full bg-rose-50 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 mb-2">Mengarahkan ke Pembayaran...</h3>
            <p class="text-sm text-gray-500 mb-6">Kamu akan diarahkan ke halaman pembayaran Midtrans</p>

            <div id="pay-button-container">
                <button id="pay-button"
                        class="w-full py-3 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-xl transition-colors duration-150">
                    Lanjutkan Pembayaran
                </button>
            </div>

            <p class="mt-4 text-xs text-gray-400">Pembayaran diproses oleh Midtrans. Data kamu aman.</p>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    window.location.href = '{{ route('midtrans.finish') }}?order_id=' + result.order_id;
                },
                onPending: function (result) {
                    window.location.href = '{{ route('midtrans.unfinish') }}?order_id=' + result.order_id;
                },
                onError: function (result) {
                    window.location.href = '{{ route('midtrans.error') }}?order_id=' + result.order_id;
                },
                onClose: function () {
                    window.location.href = '{{ route('midtrans.unfinish') }}';
                }
            });
        });
    </script>
</x-app-layout>
