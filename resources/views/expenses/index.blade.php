@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">
            {{ __('messages.expenses') }}
        </h2>
        <a href="{{ route('expenses.create') }}" class="inline-flex items-center px-6 py-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-lg shadow-rose-200 dark:shadow-none transition-all hover:scale-105">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            {{ __('messages.add_expense') ?? 'Add Expense' }}
        </a>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50 dark:border-slate-800">
                        <th class="px-8 py-5">{{ __('messages.date') }}</th>
                        <th class="px-8 py-5">{{ __('messages.name') ?? 'Name' }}</th>
                        <th class="px-8 py-5">{{ __('messages.category') ?? 'Category' }}</th>
                        <th class="px-8 py-5">{{ __('messages.amount') }} (Tsh)</th>
                        <th class="px-8 py-5 text-right">{{ __('messages.action') ?? 'Action' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                    @forelse($expenses as $expense)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/20 transition-colors group">
                        <td class="px-8 py-5 text-sm font-bold text-slate-600 dark:text-slate-400">
                            {{ isset($expense['created_at']) ? \Carbon\Carbon::parse($expense['created_at'])->format('d M, Y') : 'N/A' }}
                        </td>
                        <td class="px-8 py-5 text-sm font-black text-slate-900 dark:text-white uppercase">
                            {{ $expense['name'] ?? 'N/A' }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                @if(($expense['category'] ?? '') == 'Food') bg-orange-100 text-orange-600
                                @elseif(($expense['category'] ?? '') == 'Transport') bg-blue-100 text-blue-600
                                @elseif(($expense['category'] ?? '') == 'Fuel') bg-rose-100 text-rose-600
                                @else bg-slate-100 text-slate-600 @endif">
                                {{ $expense['category'] ?? 'Other' }}
                            </span>
                        </td>
                        <td class="px-8 py-5 font-black text-rose-600">
                            Tsh {{ number_format($expense['amount'] ?? 0) }}
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('expenses.edit', $expense['id']) }}" class="p-2 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 rounded-lg hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </a>
                                <form action="{{ route('expenses.destroy', $expense['id']) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 rounded-lg hover:scale-110 transition-transform">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-400 dark:text-slate-600 italic font-medium">
                            No expense records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
