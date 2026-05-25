<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Designer Earnings') }}</h2>
            <a href="{{ route('designer.dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                Request Payout
            </a>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Designer Earnings</h1>
            <p class="text-gray-600 mt-2">Detailed view of your template sales and earnings</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Total Earnings</h3>
                <p class="text-3xl font-bold text-green-600 mt-1">Rp {{ number_format($earningsSummary['total_earnings'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Available Balance</h3>
                <p class="text-3xl font-bold text-blue-600 mt-1">Rp {{ number_format($earningsSummary['available_balance'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">Pending Payouts</h3>
                <p class="text-3xl font-bold text-yellow-600 mt-1">Rp {{ number_format($earningsSummary['pending_payouts'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-sm font-semibold text-gray-900">Template Sales History</h2>
            </div>
            <div class="p-6">
                @if($earningsSummary['template_sales_count'] > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buyer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sale Amount</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Your Earnings</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($earningsSummary['recent_sales'] as $sale)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-medium">{{ $sale->template->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            @if($sale->buyer)
                                                {{ $sale->buyer->name }}
                                            @else
                                                <span class="text-gray-400">System</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $sale->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 text-right">Rp {{ number_format($sale->sale_amount, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium text-right">Rp {{ number_format($sale->seller_earnings, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if($sale->status === 'completed') bg-green-100 text-green-800
                                                @elseif($sale->status === 'pending') bg-yellow-100 text-yellow-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500">You haven't made any template sales yet.</p>
                        <p class="mt-4 text-sm text-gray-400">
                            When users purchase or use your premium templates, sales will appear here.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>