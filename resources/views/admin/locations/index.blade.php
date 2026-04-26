<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-gray-900 leading-tight tracking-tight">
                {{ __('messages.agent_tracking') ?? 'Agent Tracking' }}
            </h2>
            <form action="{{ route('admin.locations.index') }}" method="GET" class="flex items-center space-x-4">
                <select name="user_id" class="border-gray-200 rounded-xl text-sm font-bold focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">{{ __('messages.all_users') ?? 'All Users' }}</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ $date }}" class="border-gray-200 rounded-xl text-sm font-bold focus:ring-indigo-500 focus:border-indigo-500">
                <button type="submit" class="p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Map Area -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-4">
                        <div id="map" style="height: 600px; border-radius: 1.5rem;" class="z-0 border-4 border-gray-50"></div>
                    </div>
                </div>

                <!-- History List -->
                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-6">
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center">
                            <span class="w-1.5 h-6 bg-indigo-500 rounded-full mr-3"></span>
                            {{ __('Movement History') }}
                        </h3>
                        <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($locations as $loc)
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between hover:bg-indigo-50 transition-colors cursor-pointer" onclick="focusMarker({{ $loc->latitude }}, {{ $loc->longitude }})">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-indigo-600 shadow-sm mr-3">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-black text-gray-900">{{ $loc->user->name }}</div>
                                            <div class="text-[10px] font-bold text-gray-400">{{ \Carbon\Carbon::parse($loc->created_at)->format('H:i:s') }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-[10px] font-bold text-indigo-600 tracking-tighter">{{ round($loc->latitude, 4) }}, {{ round($loc->longitude, 4) }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-10">
                                    <div class="text-xs font-bold text-gray-400 italic">No movement recorded for this period.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const locations = {!! json_encode($locations) !!};
            
            // Initialize map with a default location or the first point in history
            const startPos = locations.length > 0 ? [locations[0].latitude, locations[0].longitude] : [0, 0];
            const map = L.map('map').setView(startPos, locations.length > 0 ? 15 : 2);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            const pathCoords = [];
            const markers = [];

            locations.forEach((loc, index) => {
                const coord = [loc.latitude, loc.longitude];
                pathCoords.push(coord);

                // Add marker for each point
                const marker = L.circleMarker(coord, {
                    radius: index == locations.length - 1 ? 8 : 4,
                    fillColor: index == locations.length - 1 ? "#ef4444" : "#4f46e5",
                    color: "#fff",
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map)
                .bindPopup(`<b>${loc.user.name}</b><br>${new Date(loc.created_at).toLocaleTimeString()}`);
                
                markers.push(marker);
            });

            // Draw line connecting points
            if (pathCoords.length > 1) {
                const polyline = L.polyline(pathCoords, {
                    color: '#4f46e5',
                    weight: 3,
                    opacity: 0.5,
                    dashArray: '5, 10'
                }).addTo(map);
                
                // Fit map to show all points
                map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
            }

            window.focusMarker = function(lat, lng) {
                map.setView([lat, lng], 18);
            };
        });
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
    @endpush
</x-app-layout>
