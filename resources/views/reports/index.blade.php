<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('messages.reports') }} (Custom Range)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Filter Form -->
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
                <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            {{ __('Filter') }}
                        </button>
                    </div>
                    <div class="flex space-x-2">
                         <a href="{{ route('reports.index', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'pdf']) }}" class="flex-1 px-4 py-3 bg-red-600 border border-transparent rounded-xl font-bold text-center text-[10px] text-white uppercase tracking-widest hover:bg-red-700 transition">
                            PDF
                        </a>
                        <a href="{{ route('reports.index', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'word']) }}" class="flex-1 px-4 py-3 bg-blue-600 border border-transparent rounded-xl font-bold text-center text-[10px] text-white uppercase tracking-widest hover:bg-blue-700 transition">
                            Word
                        </a>
                        <a href="{{ route('reports.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="flex-1 px-4 py-3 bg-emerald-600 border border-transparent rounded-xl font-bold text-center text-[10px] text-white uppercase tracking-widest hover:bg-emerald-700 transition">
                            Excel
                        </a>
                    </div>
                </form>
            </div>

            @if($startDate && $endDate)
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ __('messages.opening_value') }}</div>
                        <div class="text-xl font-black text-gray-900">{{ number_format($inventory['opening_stock_value']) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ __('messages.current_stock_value') }}</div>
                        <div class="text-xl font-black text-emerald-600">{{ number_format($inventory['current_stock_value']) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ __('messages.total_sales') }}</div>
                        <div class="text-xl font-black text-gray-900">{{ number_format($totalSales) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ __('messages.total_profit') }}</div>
                        <div class="text-xl font-black text-emerald-600">{{ number_format($totalProfit) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ __('messages.total_expenses') }}</div>
                        <div class="text-xl font-black text-red-600">{{ number_format($totalExpenses) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                    <div class="bg-indigo-600 p-6 rounded-3xl shadow-lg border border-indigo-500">
                        <div class="text-[10px] font-black text-indigo-100 uppercase tracking-widest mb-1">{{ __('messages.net_profit') }}</div>
                        <div class="text-xl font-black text-white">{{ number_format($netProfit) }} <span class="text-xs opacity-50">{{ __('messages.tzs') }}</span></div>
                    </div>
                </div>

                <!-- List Table -->
                <div class="bg-white shadow-xl sm:rounded-3xl border border-gray-100 overflow-hidden">
                    <div class="p-0 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-8 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('messages.date') }}</th>
                                    <th class="px-8 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('messages.name') }}</th>
                                    <th class="px-8 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('messages.quantity') }}</th>
                                    <th class="px-8 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('messages.price') }}</th>
                                    <th class="px-8 py-4 text-left text-xs font-black text-gray-500 uppercase tracking-widest">{{ __('messages.profit') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($sales as $sale)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-8 py-4 whitespace-nowrap text-sm font-bold text-gray-500">{{ $sale->created_at->format('d M, Y') }}</td>
                                        <td class="px-8 py-4 whitespace-nowrap text-sm font-black text-gray-900 uppercase">{{ $sale->product->name }}</td>
                                        <td class="px-8 py-4 whitespace-nowrap text-sm font-black text-gray-600">{{ $sale->quantity }}</td>
                                        <td class="px-8 py-4 whitespace-nowrap text-sm font-black text-gray-900">{{ number_format($sale->total_price) }}</td>
                                        <td class="px-8 py-4 whitespace-nowrap text-sm font-black text-emerald-600">{{ number_format($sale->profit) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-10 text-center text-sm font-bold text-gray-400 italic">No sales found for the selected range.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
