<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('messages.edit_capital') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-8">
                <form action="{{ route('capital.update', $capital) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <label for="amount" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ __('messages.amount') }} ({{ __('messages.tzs') }})</label>
                            <input type="number" name="amount" id="amount" step="0.01" value="{{ $capital->amount }}" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold" required>
                            @error('amount') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ __('messages.description') }}</label>
                            <textarea name="description" id="description" rows="3" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-medium">{{ $capital->description }}</textarea>
                            @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4">
                            <a href="{{ route('capital.index') }}" class="text-xs font-black uppercase text-gray-400 hover:text-gray-600 transition-colors">
                                {{ __('messages.cancel') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition duration-150">
                                {{ __('messages.update') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
