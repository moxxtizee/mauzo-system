@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Historia ya Mauzo (Sales)</h2>
            <p class="text-sm text-gray-500">Tazama rekodi za mauzo yote yaliyofanyika</p>
        </div>
        <a href="{{ route('sales.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm flex items-center transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Uza Bidhaa (POS)
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Tarehe & Muda</th>
                        <th class="px-6 py-4">Bidhaa</th>
                        <th class="px-6 py-4">Kiasi (Qty)</th>
                        <th class="px-6 py-4">Jumla (Total)</th>
                        @if(session('firebase_role') === 'admin')
                        <th class="px-6 py-4">Faida (Profit)</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            @if(isset($sale['created_at']))
                                {{ \Carbon\Carbon::parse($sale['created_at'])->format('d M Y, H:i') }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $sale['product_name'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $sale['quantity'] ?? 1 }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">Tsh {{ number_format($sale['total_price'] ?? 0) }}</td>
                        @if(session('firebase_role') === 'admin')
                        <td class="px-6 py-4 text-green-600 font-medium">Tsh {{ number_format($sale['profit'] ?? 0) }}</td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ session('firebase_role') === 'admin' ? 5 : 4 }}" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p>Hakuna mauzo yoyote yaliyorekodiwa.</p>
                            <a href="{{ route('sales.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Anza Kuuza Sasa</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
