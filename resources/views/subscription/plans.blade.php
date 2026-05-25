<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Paket Langganan') }}</h2>
    </x-slot>

    @php
        $plans = [
            [
                'key' => 'basic',
                'name' => 'Basic',
                'price' => 'Gratis',
                'period' => 'Selamanya',
                'description' => 'Cocok untuk mencoba',
                'features' => [
                    '1 undangan aktif',
                    'Template standar',
                    'Watermark VowSpace',
                    'Maks 50 tamu',
                    'Gallery 10 foto',
                ],
                'cta' => 'Mulai Gratis',
                'popular' => false,
                'color' => 'gray',
                'price_value' => 0,
            ],
            [
                'key' => 'premium',
                'name' => 'Premium',
                'price' => 'Rp 49.000',
                'period' => '/bulan',
                'description' => 'Untuk momen spesial',
                'features' => [
                    '5 undangan aktif',
                    'Semua template',
                    'Tanpa watermark',
                    'Unlimited tamu',
                    'Gallery unlimited',
                    'Music player',
                    'Analytics lengkap',
                    'Custom domain',
                ],
                'cta' => 'Pilih Premium',
                'popular' => true,
                'color' => 'rose',
                'price_value' => 49000,
            ],
            [
                'key' => 'exclusive',
                'name' => 'Exclusive',
                'price' => 'Rp 149.000',
                'period' => '/bulan',
                'description' => 'Untuk WO & Professional',
                'features' => [
                    'Unlimited undangan',
                    'Semua template premium',
                    'Tanpa watermark',
                    'Unlimited tamu',
                    'Gallery unlimited',
                    'Music player',
                    'Analytics advanced',
                    'Custom domain',
                    'Priority support',
                    'QR Check-in',
                    'Export data tamu',
                ],
                'cta' => 'Pilih Exclusive',
                'popular' => false,
                'color' => 'amber',
                'price_value' => 149000,
            ],
        ];

        $isOnPaidPlan = $currentPlan && in_array($currentPlan->plan, ['premium', 'exclusive']);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
        @foreach($plans as $plan)
            <div class="relative bg-white rounded-2xl border-2 shadow-sm p-6 sm:p-8 flex flex-col
                {{ $plan['popular'] ? 'border-rose-500 shadow-rose-100' : 'border-gray-200' }}">
                @if($plan['popular'])
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 bg-rose-500 text-white text-xs font-semibold rounded-full">
                        Paling Populer
                    </div>
                @endif

                @if($currentPlan && $currentPlan->plan === $plan['key'] && $currentPlan->status === 'active')
                    <div class="absolute top-3 right-3 px-2 py-0.5 bg-emerald-50 text-emerald-600 text-xs font-semibold rounded-full">
                        Paket Saat Ini
                    </div>
                @endif

                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $plan['name'] }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $plan['description'] }}</p>
                    <div class="mt-4">
                        <span class="text-3xl font-bold text-gray-900">{{ $plan['price'] }}</span>
                        <span class="text-sm text-gray-500">{{ $plan['period'] }}</span>
                    </div>
                </div>

                <ul class="mt-6 space-y-3 flex-1">
                    @foreach($plan['features'] as $feature)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span class="text-sm text-gray-600">{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                @if($plan['key'] === 'basic')
                    <form action="{{ route('subscription.update') }}" method="POST" class="mt-8">
                        @csrf
                        <input type="hidden" name="plan" value="basic">
                        <button type="submit"
                            class="w-full py-3 text-sm font-semibold rounded-xl transition-colors duration-150 bg-gray-50 hover:bg-gray-100 text-gray-900 border border-gray-200">
                            {{ $currentPlan && $currentPlan->plan === 'basic' ? 'Paket Saat Ini' : $plan['cta'] }}
                        </button>
                    </form>
                @else
                    @if($currentPlan && $currentPlan->plan === $plan['key'] && $currentPlan->status === 'active')
                        <div class="mt-8 w-full py-3 text-sm font-semibold rounded-xl text-center bg-gray-50 text-gray-500 border border-gray-200">
                            Aktif
                        </div>
                    @else
                        <form action="{{ route('subscription.checkout', $plan['key']) }}" method="POST" class="mt-8">
                            @csrf
                            <button type="submit"
                                class="w-full py-3 text-sm font-semibold rounded-xl transition-colors duration-150
                                {{ $plan['popular']
                                    ? 'bg-rose-500 hover:bg-rose-600 text-white shadow-sm'
                                    : 'bg-gray-50 hover:bg-gray-100 text-gray-900 border border-gray-200' }}">
                                {{ $plan['cta'] }}
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    @if($currentPlan)
        <div class="mt-8 bg-white rounded-xl border border-gray-200 shadow-sm p-6 max-w-5xl mx-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Paket Saat Ini</p>
                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($currentPlan->plan) }}</p>
                    @if($currentPlan->expires_at)
                        <p class="text-xs text-gray-400 mt-1">Berlaku hingga {{ $currentPlan->expires_at->format('d M Y') }}</p>
                    @endif
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-sm font-medium rounded-full">{{ ucfirst($currentPlan->status) }}</span>
            </div>
        </div>
    @else
        <div class="mt-8 bg-white rounded-xl border border-gray-200 shadow-sm p-6 max-w-5xl mx-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Paket Saat Ini</p>
                    <p class="text-lg font-semibold text-gray-900">Basic (Gratis)</p>
                </div>
                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-sm font-medium rounded-full">Active</span>
            </div>
        </div>
    @endif
</x-app-layout>
