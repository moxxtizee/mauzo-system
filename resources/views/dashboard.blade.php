@extends('layouts.app')

@section('content')
<div class="space-y-10 pb-20">
    <!-- Header & Reports -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('messages.dashboard') }}
            </h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1 font-medium">Smart Financial Tracking & Reports</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.index', ['type' => 'daily', 'export' => 'word']) }}" 
               class="flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none transition-all hover:scale-105">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                {{ __('messages.daily') }} .DOCX
            </a>
            <a href="{{ route('reports.index', ['type' => 'monthly', 'export' => 'word']) }}" 
               class="flex items-center px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-lg shadow-slate-200 dark:shadow-none transition-all hover:scale-105">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                {{ __('messages.monthly') }} .DOCX
            </a>
        </div>
    </div>

    <!-- Food Alert -->
    @if($foodAlert)
    <div class="bg-orange-50 dark:bg-orange-900/20 border-l-4 border-orange-500 p-5 rounded-2xl shadow-sm flex items-center gap-4 animate-pulse">
        <div class="bg-orange-500 p-2 rounded-full text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <div>
            <h4 class="font-black text-orange-800 dark:text-orange-400 text-sm uppercase tracking-wider">Warning!</h4>
            <p class="text-orange-700 dark:text-orange-300 text-sm font-bold">{{ __('messages.food_warning') }}</p>
        </div>
    </div>
    @endif

    <!-- 1. SALES SECTION -->
    <div class="space-y-6">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 flex items-center gap-3">
            <span class="w-8 h-px bg-slate-200 dark:bg-slate-800"></span>
            {{ __('messages.sales') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stats-card title="{{ __('messages.daily_sales') }}" amount="{{ $dailySales }}" theme="emerald" />
            <x-stats-card title="{{ __('messages.monthly_sales') }}" amount="{{ $monthlySales }}" theme="emerald" />
            <x-stats-card title="{{ __('messages.yearly_sales') }}" amount="{{ $yearlySales }}" theme="emerald" />
        </div>
    </div>

    <!-- 2. EXPENSES SECTION -->
    <div class="space-y-6">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 flex items-center gap-3">
            <span class="w-8 h-px bg-slate-200 dark:bg-slate-800"></span>
            {{ __('messages.expenses') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stats-card title="{{ __('messages.daily_expenses') }}" amount="{{ $dailyExpense }}" theme="rose" />
            <x-stats-card title="{{ __('messages.monthly_expenses') }}" amount="{{ $monthlyExpense }}" theme="rose" />
            <x-stats-card title="{{ __('messages.yearly_expenses') }}" amount="{{ $yearlyExpense }}" theme="rose" />
        </div>
    </div>

    <!-- 3. FOOD SECTION -->
    <div class="space-y-6">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 flex items-center gap-3">
            <span class="w-8 h-px bg-slate-200 dark:bg-slate-800"></span>
            {{ __('messages.food_budget') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-stats-card title="{{ __('messages.daily_food') }}" amount="{{ $dailyFood }}" theme="orange" />
            <x-stats-card title="{{ __('messages.monthly_food') }}" amount="{{ $monthlyFood }}" theme="orange" />
        </div>
    </div>

    <!-- 4. PROFIT SECTION -->
    <div class="space-y-6">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 flex items-center gap-3">
            <span class="w-8 h-px bg-slate-200 dark:bg-slate-800"></span>
            {{ __('messages.profit_analysis') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stats-card title="{{ __('messages.daily_profit') }}" amount="{{ $dailyProfit }}" theme="blue" />
            <x-stats-card title="{{ __('messages.monthly_profit') }}" amount="{{ $monthlyProfit }}" theme="blue" />
            <x-stats-card title="{{ __('messages.yearly_profit') }}" amount="{{ $yearlyProfit }}" theme="blue" />
        </div>
    </div>

    <!-- 5. RECENT TRANSACTIONS TABLE -->
    <div class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 overflow-hidden transition-colors">
        <div class="p-8 border-b border-slate-50 dark:border-slate-800 flex justify-between items-center bg-slate-50/30 dark:bg-slate-900/10">
            <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">{{ __('messages.transactions') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50 dark:border-slate-800">
                        <th class="px-8 py-5">{{ __('messages.date') }}</th>
                        <th class="px-8 py-5 text-right">{{ __('messages.amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                    @foreach($latestSales as $sale)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/20 transition-colors">
                        <td class="px-8 py-5 text-sm font-bold text-slate-600 dark:text-slate-400">
                            {{ isset($sale['created_at']) ? \Carbon\Carbon::parse($sale['created_at'])->format('d M, Y H:i') : 'N/A' }}
                        </td>
                        <td class="px-8 py-5 text-right font-black text-emerald-600">
                            + Tsh {{ number_format($sale['total_price'] ?? 0) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Component: Stats Card (Inline Blade Component style) -->
@php
if (!function_exists('stats_card_styles')) {
    function stats_card_styles($theme) {
        $colors = [
            'emerald' => 'emerald',
            'rose' => 'rose',
            'orange' => 'orange',
            'blue' => 'blue',
            'indigo' => 'indigo'
        ];
        $c = $colors[$theme] ?? 'blue';
        return [
            'bg' => "bg-$c-50 dark:bg-$c-900/20",
            'text' => "text-$c-600 dark:text-$c-400",
            'shadow' => "shadow-$c-100",
            'border' => "border-$c-50 dark:border-$c-900/30",
            'badge' => "text-$c-400 bg-$c-50 dark:bg-$c-900/40"
        ];
    }
}
@endphp
@endsection

@section('components')
{{-- Normally I'd use an anonymous component, but for one file, I'll use a manual macro or just repeat the HTML. 
     I'll use a Blade @component or @include but here I'll just write it for clarity --}}
@endsection
