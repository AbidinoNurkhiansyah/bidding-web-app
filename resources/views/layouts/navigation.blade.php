<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 fixed w-full top-0 z-50 shadow-sm">
    @php
    $unbiddenCount = 0;
    $waitingQuotationCount = 0;
    $newQuotationCount = 0;
    if(Auth::check()) {
    $userId = Auth::id();
    $isAdmin = Auth::user()->isAdmin();

    // Count for Products (New unbidden items for Suppliers)
    if (!$isAdmin) {
    $unbiddenCount = \Illuminate\Support\Facades\Cache::remember('unbidden_count_' . $userId, 60, function() use ($userId) {
    return \App\Models\Product::where('bid_end_datetime', '>', Carbon\Carbon::now())
    ->whereDoesntHave('bids', function($query) use ($userId){
    $query->where('user_id', $userId);
    })
    ->count();
    });
    }

    // Count for Win Product (Waiting Quotation)
    $waitingQuotationCount = \Illuminate\Support\Facades\Cache::remember('waiting_quo_count_' . $userId . '_' . ($isAdmin ? 'admin' : 'user'), 30, function() use ($userId, $isAdmin) {
    $q = \App\Models\Product::where('bid_end_datetime', '<', \Carbon\Carbon::now())
        ->whereNotNull('id_winner')
        ->where('id_winner', '!=', '')
        ->where(function($sub) {
        $sub->whereNull('quotation_no')->orWhere('quotation_no', '');
        });

        if (!$isAdmin) {
        $q->where('id_winner', $userId);
        }

        return $q->count();
        });

        // Count for Quotation (New status for Admin)
        if ($isAdmin) {
        $newQuotationCount = \Illuminate\Support\Facades\Cache::remember('new_quotation_count_admin', 60, function() {
        return \App\Models\Quotation::where('status', 'NEW')
        ->orderBy('date_created', 'desc')
        ->limit(500)
        ->get()
        ->count();
        });
        }
        }
        @endphp
        <!-- Primary Navigation Menu -->
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">


                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                            {{ __('Products') }}
                            @if(Auth::check() && !Auth::user()->isAdmin() && $unbiddenCount > 0)
                            <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-red-500 rounded-full">
                                {{ $unbiddenCount }}
                            </span>
                            @endif
                        </x-nav-link>

                        <x-nav-link :href="route('my-bids')" :active="request()->routeIs('my-bids')">
                            {{ __('My Bids') }}
                        </x-nav-link>

                        <x-nav-link :href="route('win-products')" :active="request()->routeIs('win-products')">
                            {{ __('Win Product') }}
                            @if(Auth::check() && $waitingQuotationCount > 0)
                            <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-red-500 rounded-full shadow-sm">
                                {{ $waitingQuotationCount }}
                            </span>
                            @endif
                        </x-nav-link>

                        <x-nav-link :href="route('quotations.index')" :active="request()->routeIs('quotations.*')">
                            {{ __('Quotation') }}
                        </x-nav-link>

                        @auth
                        @if(Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Admin Panel') }}
                        </x-nav-link>
                        @endif
                        @endauth
                    </div>
                </div>

                <!-- Auth & Navigation Controls -->
                <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-5">
                    @auth
                    <!-- User Info -->
                    <div class="flex items-center px-3 py-1 bg-gray-50 rounded-full border border-gray-100">
                        <div class="h-2 w-2 rounded-full bg-emerald-500 mr-2"></div>
                        <span class="text-sm font-bold text-gray-700">{{ Auth::user()->name }}</span>
                    </div>



                    <!-- Logout Control -->
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="hidden">
                        @csrf
                    </form>

                    <button onclick="confirmLogout()" class="inline-flex items-center px-4 py-1.5 text-sm font-bold text-gray-500 hover:text-red-600 border border-transparent hover:border-red-100 hover:bg-red-50 rounded-lg transition-all duration-200">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        {{ __('Logout') }}
                    </button>
                    @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-bold rounded-lg hover:bg-black transition-all">Register</a>
                    </div>
                    @endauth
                </div>

                <!-- Hamburger -->
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">


                <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')" class="flex justify-between items-center">
                    <span>{{ __('Products') }}</span>
                    @if(Auth::check() && !Auth::user()->isAdmin() && isset($unbiddenCount) && $unbiddenCount > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $unbiddenCount }}
                    </span>
                    @endif
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('my-bids')" :active="request()->routeIs('my-bids')">
                    {{ __('My Bids') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('win-products')" :active="request()->routeIs('win-products')" class="flex justify-between items-center">
                    <span>{{ __('Win Product') }}</span>
                    @if(Auth::check() && isset($waitingQuotationCount) && $waitingQuotationCount > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $waitingQuotationCount }}
                    </span>
                    @endif
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('quotations.index')" :active="request()->routeIs('quotations.*')" class="flex justify-between items-center">
                    <span>{{ __('Quotation') }}</span>
                    @if(Auth::check() && Auth::user()->isAdmin() && isset($newQuotationCount) && $newQuotationCount > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $newQuotationCount }}
                    </span>
                    @endif
                </x-responsive-nav-link>

                @auth
                @if(Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Admin Panel') }}
                </x-responsive-nav-link>
                @endif
                @endauth
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">


                    <!-- Authentication -->
                    <x-responsive-nav-link onclick="event.preventDefault(); confirmLogout();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </div>
                @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                </div>
                @endauth
            </div>
        </div>
</nav>