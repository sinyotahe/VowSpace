<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Designer Dashboard') }}</h2>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Designer Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome back, {{ auth()->user()->name }}!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">Recent Template Sales</h3>
                </div>
                <div class="p-6">
                    @if($earningsSummary['recent_sales']->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($earningsSummary['recent_sales'] as $sale)
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium text-gray-800">{{ $sale->template->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $sale->created_at->format('d M Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-green-600">Rp {{ number_format($sale->seller_earnings, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No sales yet</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">Request Payout</h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('designer.request-payout') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount (Rp)</label>
                            <input type="number" name="amount" min="1" step="1000"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('amount') }}" required>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payout Method</label>
                            <select name="method"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Select method</option>
                                <option value="bank" {{ old('method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="ewallet" {{ old('method') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                            </select>
                            @error('method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @if(old('method') == 'bank')
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Details</label>
                                <textarea name="details[bank_name]" placeholder="Bank Name"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          rows="2">{{ old('details.bank_name') }}</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                                <input type="text" name="details[account_number]" placeholder="Account Number"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       value="{{ old('details.account_number') }}">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Account Name</label>
                                <input type="text" name="details[account_name]" placeholder="Account Name"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       value="{{ old('details.account_name') }}">
                            </div>
                        @elseif(old('method') == 'ewallet')
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">E-Wallet Provider</label>
                                <select name="details[provider]"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select provider</option>
                                    <option value="gopay" {{ old('details.provider') == 'gopay' ? 'selected' : '' }}>GoPay</option>
                                    <option value="dana" {{ old('details.provider') == 'dana' ? 'selected' : '' }}>Dana</option>
                                    <option value="ovo" {{ old('details.provider') == 'ovo' ? 'selected' : '' }}>OVO</option>
                                    <option value="linkaja" {{ old('details.provider') == 'linkaja' ? 'selected' : '' }}>LinkAja</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="tel" name="details[phone]" placeholder="Phone Number"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       value="{{ old('details.phone') }}">
                            </div>
                        @endif
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
                                Request Payout
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>