<section id="gift" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Wedding Gift</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Doa restu adalah hadiah terbaik. Namun jika ingin memberi tanda kasih, silakan melalui:</p>

        @if($invitation->bank_name || $invitation->bank_account || $invitation->bank_holder)
            <div class="bg-gray-50 rounded-2xl p-5 md:p-8 text-left space-y-4 mb-6">
                <div class="flex items-center gap-3 mb-4">
                    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h4 class="text-base font-semibold text-gray-900">Transfer Bank</h4>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if($invitation->bank_name)
                    <div>
                        <p class="text-xs text-gray-500">Bank</p>
                        <p class="text-sm font-medium text-gray-900">{{ $invitation->bank_name }}</p>
                    </div>
                    @endif
                    @if($invitation->bank_account)
                    <div>
                        <p class="text-xs text-gray-500">No. Rekening</p>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-medium text-gray-900 break-all">{{ $invitation->bank_account }}</p>
                            <button @click="copyText('{{ $invitation->bank_account }}')" type="button" class="text-rose-500 hover:text-rose-600 shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
                @if($invitation->bank_holder)
                <div>
                    <p class="text-xs text-gray-500">Atas Nama</p>
                    <p class="text-sm font-medium text-gray-900">{{ $invitation->bank_holder }}</p>
                </div>
                @endif
            </div>
        @endif

        @if($invitation->getFirstMediaUrl('qris_image'))
            <div class="bg-gray-50 rounded-2xl p-5 md:p-8 text-center">
                <h4 class="text-base font-semibold text-gray-900 mb-4">QRIS</h4>
                <img src="{{ $invitation->getFirstMediaUrl('qris_image') }}" alt="QRIS" class="w-40 h-40 md:w-48 md:h-48 mx-auto rounded-xl shadow-sm">
                <p class="text-xs text-gray-500 mt-3">Scan QR di atas untuk transfer</p>
            </div>
        @endif
    </div>
</section>
