@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-4">
        <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Sajili Bidhaa Mpya</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('products.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Jina la Bidhaa</label>
                <input type="text" id="name" name="name" required value="{{ old('name') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Mfano: Sukari Kg 1">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="buying_price" class="block text-sm font-medium text-gray-700 mb-2">Bei ya Kununua (Tsh)</label>
                    <input type="number" id="buying_price" name="buying_price" required min="0" value="{{ old('buying_price') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Mfano: 2500">
                </div>
                <div>
                    <label for="selling_price" class="block text-sm font-medium text-gray-700 mb-2">Bei ya Kuuza (Tsh)</label>
                    <input type="number" id="selling_price" name="selling_price" required min="0" value="{{ old('selling_price') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Mfano: 3000">
                </div>
            </div>

            <div>
                <label for="opening_stock" class="block text-sm font-medium text-gray-700 mb-2">Idadi ya Kuanzia (Opening Stock)</label>
                <input type="number" id="opening_stock" name="opening_stock" required min="0" value="{{ old('opening_stock') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Mfano: 50">
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                    Hifadhi Bidhaa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
