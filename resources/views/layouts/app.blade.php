<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAUZO Financial System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            text: '#f8fafc'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; transition: background-color 0.3s ease; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-dark-bg flex h-screen overflow-hidden text-slate-900 dark:text-dark-text">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 dark:bg-slate-950 text-white flex flex-col hidden md:flex border-r border-slate-800 dark:border-slate-800">
        <div class="h-16 flex items-center justify-center font-bold text-2xl tracking-widest border-b border-slate-800">
            MAUZO
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 hover:bg-blue-600 shadow-lg shadow-blue-900/20' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                {{ __('messages.dashboard') }}
            </a>
            
            @if(session('firebase_role') === 'admin')
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('products.*') ? 'bg-blue-600 hover:bg-blue-600 shadow-lg shadow-blue-900/20' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                {{ __('messages.products') ?? 'Products' }}
            </a>
            @endif

            <a href="{{ route('sales.create') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('sales.create') ? 'bg-blue-600 hover:bg-blue-600 shadow-lg shadow-blue-900/20' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                {{ __('messages.sales') }}
            </a>

            <a href="{{ route('expenses.index') }}" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition {{ request()->routeIs('expenses.*') ? 'bg-blue-600 hover:bg-blue-600 shadow-lg shadow-blue-900/20' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                {{ __('messages.expenses') }}
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-800 space-y-4">
            <!-- Lang Toggle -->
            <div class="flex items-center justify-between px-2 text-xs font-bold text-slate-400">
                <span>{{ strtoupper(app()->getLocale()) }}</span>
                <div class="flex gap-2">
                    <a href="{{ route('lang.switch', 'en') }}" class="hover:text-white {{ app()->getLocale() == 'en' ? 'text-blue-500' : '' }}">EN</a>
                    <a href="{{ route('lang.switch', 'sw') }}" class="hover:text-white {{ app()->getLocale() == 'sw' ? 'text-blue-500' : '' }}">SW</a>
                </div>
            </div>

            <div class="flex items-center px-2">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(session('firebase_role', 'U'), 0, 1)) }}
                </div>
                <div class="ml-3 truncate">
                    <p class="text-sm font-medium capitalize">{{ session('firebase_role', 'User') }}</p>
                    <p class="text-[10px] text-slate-400">ID: {{ substr(session('firebase_uid', 'N/A'), 0, 8) }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 rounded-xl text-sm font-bold transition">
                    {{ __('messages.logout') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-16 bg-white dark:bg-dark-card shadow-sm dark:shadow-none border-b border-gray-100 dark:border-slate-800 flex items-center px-6 justify-between transition-colors">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-600 dark:text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="text-lg font-bold hidden md:block text-slate-800 dark:text-white">MAUZO Smart System</h1>
            </div>

            <div class="flex items-center gap-6">
                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-lg bg-gray-100 dark:bg-slate-800 text-slate-600 dark:text-yellow-400 hover:scale-110 transition">
                    <template x-if="!darkMode">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    </template>
                    <template x-if="darkMode">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M16.95 16.95l.707.707M7.05 7.05l.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                    </template>
                </button>

                <div class="hidden sm:flex flex-col items-end">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ now()->format('l') }}</p>
                    <p class="text-sm font-black text-slate-700 dark:text-slate-300">{{ now()->format('M j, Y') }}</p>
                </div>
            </div>
        </header>

        <!-- Scrollable Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-dark-bg p-6 transition-colors">
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm animate-bounce">
                    <p class="text-sm text-emerald-700 dark:text-emerald-400 font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-rose-50 dark:bg-rose-900/20 border-l-4 border-rose-500 p-4 rounded-xl shadow-sm">
                    <p class="text-sm text-rose-700 dark:text-rose-400 font-bold">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
