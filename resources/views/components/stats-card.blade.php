@props(['title', 'amount', 'theme'])

@php
$colors = [
    'emerald' => ['bg' => 'bg-emerald-50 dark:bg-emerald-900/20', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-50 dark:border-emerald-900/30', 'badge' => 'text-emerald-400 bg-emerald-50 dark:bg-emerald-900/40'],
    'rose' => ['bg' => 'bg-rose-50 dark:bg-rose-900/20', 'text' => 'text-rose-600 dark:text-rose-400', 'border' => 'border-rose-50 dark:border-rose-900/30', 'badge' => 'text-rose-400 bg-rose-50 dark:bg-rose-900/40'],
    'orange' => ['bg' => 'bg-orange-50 dark:bg-orange-900/20', 'text' => 'text-orange-600 dark:text-orange-400', 'border' => 'border-orange-50 dark:border-orange-900/30', 'badge' => 'text-orange-400 bg-orange-50 dark:bg-orange-900/40'],
    'blue' => ['bg' => 'bg-blue-50 dark:bg-blue-900/20', 'text' => 'text-blue-600 dark:text-blue-400', 'border' => 'border-blue-50 dark:border-blue-900/30', 'badge' => 'text-blue-400 bg-blue-50 dark:bg-blue-900/40'],
];
$c = $colors[$theme] ?? $colors['blue'];
@endphp

<div class="group bg-white dark:bg-dark-card rounded-[2rem] p-6 shadow-xl shadow-slate-200/50 dark:shadow-none border {{ $c['border'] }} transition-all hover:scale-[1.02] hover:shadow-2xl hover:shadow-slate-200 dark:hover:shadow-none">
    <div class="flex justify-between items-start mb-4">
        <div class="p-3 rounded-2xl {{ $c['bg'] }} {{ $c['text'] }} transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @if($theme == 'emerald') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                @elseif($theme == 'rose') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                @elseif($theme == 'orange') <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.703 2.703 0 00-3 0 2.704 2.704 0 01-3 0 2.703 2.703 0 00-3 0 2.704 2.704 0 01-1.5-.454M12 21c-5.523 0-10-4.477-10-10s4.477-10 10-10 10 4.477 10 10-4.477 10-10 10z"></path>
                @else <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                @endif
            </svg>
        </div>
        <span class="text-[9px] font-black uppercase tracking-widest {{ $c['badge'] }} px-2 py-1 rounded-md">Status OK</span>
    </div>
    <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider">{{ $title }}</p>
    <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">Tsh {{ number_format($amount) }}</h4>
</div>
