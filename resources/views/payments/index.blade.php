<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('subscription.plans') }}" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Riwayat Pembayaran') }}</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        @if($payments->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75c0 .414.336.75.75.75h-2.25m-3-3v3m0 0H3" />
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Belum Ada Pembayaran</h3>
                <p class="mt-1 text-sm text-gray-500">Kamu belum melakukan pembayaran apapun. Silakan pilih paket langganan terlebih dahulu.</p>
                <a href="{{ route('subscription.plans') }}" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-xl transition-colors duration-150">
                    Lihat Paket Langganan
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <th class="text-left px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Tanggal</th>
                                <th class="text-left px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Paket</th>
                                <th class="text-left px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Jumlah</th>
                                <th class="text-left px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Metode</th>
                                <th class="text-left px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Status</th>
                                <th class="text-center px-6 py-4 font-semibold text-gray-600 text-xs uppercase tracking-wider">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($payments as $payment)
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                        {{ $payment->paid_at ? $payment->paid_at->format('d M Y') : $payment->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-medium text-gray-900">{{ $payment->subscription?->plan ? ucfirst($payment->subscription->plan) : '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($payment->method)
                                            <span class="capitalize text-gray-700">{{ $payment->method }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusStyles = [
                                                'paid' => 'bg-emerald-50 text-emerald-600',
                                                'pending' => 'bg-amber-50 text-amber-600',
                                                'failed' => 'bg-red-50 text-red-600',
                                            ];
                                            $statusLabels = [
                                                'paid' => 'Lunas',
                                                'pending' => 'Pending',
                                                'failed' => 'Gagal',
                                            ];
                                            $style = $statusStyles[$payment->status] ?? 'bg-gray-50 text-gray-600';
                                            $label = $statusLabels[$payment->status] ?? ucfirst($payment->status);
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full {{ $style }}">
                                            @if($payment->status === 'paid')
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                            @elseif($payment->status === 'pending')
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @elseif($payment->status === 'failed')
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            @endif
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($payment->proof_image)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::url($payment->proof_image) }}"
                                               target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg transition-colors duration-150">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
                                                </svg>
                                                Lihat
                                            </a>
                                        @else
                                            <span class="text-gray-300 text-xs">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
