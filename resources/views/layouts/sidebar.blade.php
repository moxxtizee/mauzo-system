<!-- Desktop Sidebar -->
<div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-slate-950 shadow-2xl overflow-hidden">
    <div class="flex flex-col flex-grow pt-8 overflow-y-auto">
        <!-- Logo Section -->
        <div class="flex flex-col items-center flex-shrink-0 px-6 mb-10">
            <img src="https://i.postimg.cc/qRdrsMkZ/moxx-logo-2.png" alt="Logo" class="h-16 w-auto mb-3 filter drop-shadow-lg">
            <div class="h-1 w-12 bg-amber-500 rounded-full"></div>
        </div>

        <div class="flex-grow flex flex-col justify-between">
            <nav class="flex-1 px-4 space-y-1.5">
                <x-nav-link-sidebar :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
                    {{ __('messages.dashboard') }}
                </x-nav-link-sidebar>

                @if(Auth::user()->role === 'admin')
                    <div class="pt-4 pb-2 px-3">
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('messages.inventory_management') }}</span>
                    </div>

                    <x-nav-link-sidebar :href="route('products.index')" :active="request()->routeIs('products.*')" icon="shopping-bag">
                        {{ __('messages.products') }}
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('capital.index')" :active="request()->routeIs('capital.*')" icon="library">
                        {{ __('messages.capital') }}
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('expenses.index')" :active="request()->routeIs('expenses.*')" icon="credit-card">
                        {{ __('messages.expenses') }}
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('users.index')" :active="request()->routeIs('users.*')" icon="users">
                        {{ __('messages.user_management') ?? 'User Management' }}
                    </x-nav-link-sidebar>

                    <x-nav-link-sidebar :href="route('admin.locations.index')" :active="request()->routeIs('admin.locations.*')" icon="map">
                        {{ __('messages.agent_tracking') ?? 'Agent Tracking' }}
                    </x-nav-link-sidebar>
                @endif

                <div class="pt-4 pb-2 px-3">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ __('messages.operations') }}</span>
                </div>

                <x-nav-link-sidebar :href="route('sales.index')" :active="request()->routeIs('sales.*')" icon="currency-dollar">
                    {{ __('messages.sales') }}
                </x-nav-link-sidebar>

                <div x-data="{ open: {{ request()->routeIs('reports.*') ? 'true' : 'false' }} }" class="relative">
                    <button @click="open = !open" class="w-full flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 hover:text-white transition-all duration-200 group">
                        <svg class="mr-3 h-5 w-5 text-slate-500 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>{{ __('messages.reports') }}</span>
                        <svg :class="open ? 'rotate-180' : ''" class="ml-auto h-4 w-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 space-y-1 pl-12">
                        <a href="{{ route('reports.index') }}" class="block py-2 text-xs font-semibold text-slate-400 hover:text-amber-400 {{ request()->routeIs('reports.index') ? 'text-amber-500' : '' }}">{{ __('messages.custom_range') }}</a>
                        <a href="{{ route('reports.daily') }}" class="block py-2 text-xs font-semibold text-slate-400 hover:text-amber-400 {{ request()->routeIs('reports.daily') ? 'text-amber-500' : '' }}">{{ __('messages.daily_report') }}</a>
                        <a href="{{ route('reports.weekly') }}" class="block py-2 text-xs font-semibold text-slate-400 hover:text-amber-400 {{ request()->routeIs('reports.weekly') ? 'text-amber-500' : '' }}">{{ __('messages.weekly_report') }}</a>
                        <a href="{{ route('reports.monthly') }}" class="block py-2 text-xs font-semibold text-slate-400 hover:text-amber-400 {{ request()->routeIs('reports.monthly') ? 'text-amber-500' : '' }}">{{ __('messages.monthly_report') }}</a>
                        <a href="{{ route('reports.yearly') }}" class="block py-2 text-xs font-semibold text-slate-400 hover:text-amber-400 {{ request()->routeIs('reports.yearly') ? 'text-amber-500' : '' }}">{{ __('messages.yearly_report') }}</a>
                    </div>
                </div>
            </nav>

            <div class="px-4 pb-8 space-y-4">
                <div class="flex items-center justify-between bg-slate-900 p-1.5 rounded-2xl border border-slate-800">
                    <a href="{{ route('lang.switch', 'en') }}" class="flex-1 py-2 text-center rounded-xl transition-all duration-200 {{ app()->getLocale() == 'en' ? 'bg-amber-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">
                        <span class="text-[10px] uppercase tracking-wider">English</span>
                    </a>
                    <a href="{{ route('lang.switch', 'sw') }}" class="flex-1 py-2 text-center rounded-xl transition-all duration-200 {{ app()->getLocale() == 'sw' ? 'bg-amber-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">
                        <span class="text-[10px] uppercase tracking-wider">Swahili</span>
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-bold text-slate-400 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-all duration-200 group">
                        <svg class="mr-3 h-5 w-5 text-slate-500 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        {{ __('messages.logout') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Panel -->
<div x-show="mobileSidebarOpen" 
     class="fixed inset-y-0 left-0 flex flex-col w-64 bg-slate-950 z-50 md:hidden shadow-2xl"
     x-transition:enter="transition ease-in-out duration-300 transform" 
     x-transition:enter-start="-translate-x-full" 
     x-transition:enter-end="translate-x-0" 
     x-transition:leave="transition ease-in-out duration-300 transform" 
     x-transition:leave-start="translate-x-0" 
     x-transition:leave-end="-translate-x-full">
    
    <div class="absolute top-0 right-0 -mr-12 pt-4">
        <button @click="mobileSidebarOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    
    <div class="flex-1 h-0 pt-8 pb-4 overflow-y-auto">
        <div class="flex flex-col items-center flex-shrink-0 px-6 mb-10">
            <img src="https://i.postimg.cc/qRdrsMkZ/moxx-logo-2.png" alt="Logo" class="h-12 w-auto mb-2">
            <div class="h-1 w-10 bg-amber-500 rounded-full"></div>
        </div>
        <nav class="px-2 space-y-1">
            <!-- Mobile nav links -->
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-bold text-white rounded-xl hover:bg-white/5 transition-all duration-200">Dashboard</a>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">Products</a>
                <a href="{{ route('capital.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">Capital</a>
                <a href="{{ route('expenses.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">Expenses</a>
                <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">User Management</a>
                <a href="{{ route('admin.locations.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">Agent Tracking</a>
            @endif
            <a href="{{ route('sales.index') }}" class="flex items-center px-4 py-3 text-sm font-bold text-slate-300 rounded-xl hover:bg-white/5 transition-all duration-200">Sales</a>
            
            <div class="px-4 py-6 border-t border-slate-900 mt-4">
                <div class="grid grid-cols-2 gap-2">
                     <a href="{{ route('lang.switch', 'en') }}" class="py-2 text-center rounded-lg text-[10px] font-bold {{ app()->getLocale() == 'en' ? 'bg-amber-500 text-slate-950' : 'bg-slate-900 text-slate-400' }}">EN</a>
                     <a href="{{ route('lang.switch', 'sw') }}" class="py-2 text-center rounded-lg text-[10px] font-bold {{ app()->getLocale() == 'sw' ? 'bg-amber-500 text-slate-950' : 'bg-slate-900 text-slate-400' }}">SW</a>
                </div>
            </div>
        </nav>
    </div>
</div>
