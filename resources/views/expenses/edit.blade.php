@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto pb-20">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">
            {{ __('messages.edit_expense') ?? 'Edit Expense' }}
        </h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1 font-medium italic">Modify the details of this expenditure.</p>
    </div>

    <div class="bg-white dark:bg-dark-card rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 p-10 transition-colors">
        <form action="{{ route('expenses.update', $expense['id']) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-8">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] mb-3">
                        {{ __('messages.name') ?? 'Expense Name' }}
                    </label>
                    <input type="text" name="name" id="name" value="{{ $expense['name'] ?? '' }}"
                        class="block w-full bg-slate-50 dark:bg-slate-900/50 border-none rounded-2xl py-4 px-6 text-slate-900 dark:text-white font-bold placeholder:text-slate-300 dark:placeholder:text-slate-700 focus:ring-2 focus:ring-rose-500 transition-all" required>
                    @error('name') <p class="mt-2 text-xs text-rose-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] mb-3">
                        {{ __('messages.category') ?? 'Category' }}
                    </label>
                    <select name="category" id="category" 
                        class="block w-full bg-slate-50 dark:bg-slate-900/50 border-none rounded-2xl py-4 px-6 text-slate-900 dark:text-white font-bold focus:ring-2 focus:ring-rose-500 transition-all appearance-none" required>
                        <option value="Food" {{ ($expense['category'] ?? '') == 'Food' ? 'selected' : '' }}>Food</option>
                        <option value="Transport" {{ ($expense['category'] ?? '') == 'Transport' ? 'selected' : '' }}>Transport</option>
                        <option value="Fuel" {{ ($expense['category'] ?? '') == 'Fuel' ? 'selected' : '' }}>Fuel</option>
                        <option value="Utilities" {{ ($expense['category'] ?? '') == 'Utilities' ? 'selected' : '' }}>Utilities</option>
                        <option value="Other" {{ ($expense['category'] ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] mb-3">
                        {{ __('messages.amount') ?? 'Amount' }} (Tsh)
                    </label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Tsh</span>
                        <input type="number" name="amount" id="amount" value="{{ $expense['amount'] ?? 0 }}"
                            class="block w-full bg-slate-50 dark:bg-slate-900/50 border-none rounded-2xl py-4 pl-16 pr-6 text-slate-900 dark:text-white font-black text-xl placeholder:text-slate-300 dark:placeholder:text-slate-700 focus:ring-2 focus:ring-rose-500 transition-all" required>
                    </div>
                    @error('amount') <p class="mt-2 text-xs text-rose-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between pt-6">
                    <a href="{{ route('expenses.index') }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                        {{ __('messages.cancel') ?? 'Cancel' }}
                    </a>
                    <button type="submit" class="inline-flex items-center px-10 py-4 bg-rose-600 hover:bg-rose-700 text-white font-black text-xs uppercase tracking-[0.2em] rounded-2xl shadow-lg shadow-rose-200 dark:shadow-none transition-all hover:scale-105 active:scale-95">
                        {{ __('messages.update') ?? 'Update Expense' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
