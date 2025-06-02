<nav x-data="{ open: false, activeDropdown: null }" class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-700 transition-colors duration-300 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 dark:text-blue-400 transition-colors duration-300">
                        Yalink
                    </a>
                </div>

                <!-- Navigation Links Desktop -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Accueil') }}
                    </x-nav-link>
                    
                    <!-- Dropdown Réalisations -->
                    <div class="relative" 
                         x-data="{ open: false }" 
                         @mouseenter="if (window.innerWidth >= 640) open = true" 
                         @mouseleave="if (window.innerWidth >= 640) open = false"
                         @click.outside="open = false">
                        <button 
                            @click="open = !open"
                            class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out {{ request()->routeIs('portfolio') || request()->routeIs('mobile-apps') ? 'bg-blue-50 text-blue-700' : '' }}"
                        >
                            {{ __('Réalisations') }}
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-1 transform scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-1 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="absolute left-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-[60] border border-gray-200 dark:border-gray-700 overflow-hidden"
                            style="display: none;"
                        >
                            <div class="py-2">
                                <a href="{{ route('portfolio') }}" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-700 transition duration-150">
                                    <i class="ri-folder-line mr-3 text-blue-500"></i>
                                    <div>
                                        <div class="font-medium">Tous les projets</div>
                                        <div class="text-xs text-gray-500">Portfolio complet</div>
                                    </div>
                                </a>
                                <a href="{{ route('mobile-apps') }}" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-gray-700 hover:text-green-700 transition duration-150">
                                    <i class="ri-smartphone-line mr-3 text-green-500"></i>
                                    <div>
                                        <div class="font-medium">Apps Mobiles</div>
                                        <div class="text-xs text-gray-500">React Native, Flutter</div>
                                    </div>
                                </a>
                                <a href="{{ route('portfolio') }}#web-projects" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-purple-50 dark:hover:bg-gray-700 hover:text-purple-700 transition duration-150">
                                    <i class="ri-global-line mr-3 text-purple-500"></i>
                                    <div>
                                        <div class="font-medium">Projets Web</div>
                                        <div class="text-xs text-gray-500">Laravel, Vue.js</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Services -->
                    <div class="relative" 
                         x-data="{ open: false }" 
                         @mouseenter="if (window.innerWidth >= 640) open = true" 
                         @mouseleave="if (window.innerWidth >= 640) open = false"
                         @click.outside="open = false">
                        <button 
                            @click="open = !open"
                            class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out"
                        >
                            {{ __('Services') }}
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-1 transform scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-1 transform scale-100"
                            x-transition:leave-end="opacity-0 transform scale-95"
                            class="absolute left-0 mt-2 w-64 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-[60] border border-gray-200 dark:border-gray-700 overflow-hidden"
                            style="display: none;"
                        >
                            <div class="py-2">
                                <a href="{{ route('consultations.index') }}" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-gray-700 hover:text-green-700 transition duration-150">
                                    <i class="ri-video-chat-line mr-3 text-green-500"></i>
                                    <div>
                                        <div class="font-medium">Consultation Vidéo</div>
                                        <div class="text-xs text-gray-500">WhatsApp • 25€-90€</div>
                                    </div>
                                </a>
                                <a href="#" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-700 transition duration-150">
                                    <i class="ri-smartphone-line mr-3 text-blue-500"></i>
                                    <div>
                                        <div class="font-medium">Développement Mobile</div>
                                        <div class="text-xs text-gray-500">Apps iOS & Android</div>
                                    </div>
                                </a>
                                <a href="#" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-purple-50 dark:hover:bg-gray-700 hover:text-purple-700 transition duration-150">
                                    <i class="ri-global-line mr-3 text-purple-500"></i>
                                    <div>
                                        <div class="font-medium">Développement Web</div>
                                        <div class="text-xs text-gray-500">Sites & Applications</div>
                                    </div>
                                </a>
                                <a href="#" 
                                   @click="open = false"
                                   class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-pink-50 dark:hover:bg-gray-700 hover:text-pink-700 transition duration-150">
                                    <i class="ri-palette-line mr-3 text-pink-500"></i>
                                    <div>
                                        <div class="font-medium">Design UI/UX</div>
                                        <div class="text-xs text-gray-500">Interface & Expérience</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bouton Consultation mis en évidence -->
                    <a href="{{ route('consultations.index') }}" 
                       class="inline-flex items-center bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:from-green-600 hover:to-emerald-700 transition-all duration-200 shadow-sm hover:shadow-md ml-2">
                        <i class="ri-video-chat-line mr-2"></i>
                        {{ __('Consultation') }}
                    </a>
                    
                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')" class="px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Contact') }}
                    </x-nav-link>
                    
                    @auth
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.contacts')" :active="request()->routeIs('admin.contacts*')" class="px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Contacts') }}
                        @php
                            $unreadCount = \App\Models\Contact::unread()->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $unreadCount }}</span>
                        @endif
                    </x-nav-link>
                    <x-nav-link :href="route('admin.consultations')" :active="request()->routeIs('admin.consultations*')" class="px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Consultations') }}
                        @php
                            $upcomingConsultations = \App\Models\Consultation::upcoming()->count();
                        @endphp
                        @if($upcomingConsultations > 0)
                            <span class="ml-1 bg-blue-500 text-white text-xs rounded-full px-2 py-1">{{ $upcomingConsultations }}</span>
                        @endif
                    </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown & Auth -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Se déconnecter') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @else
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-lg text-sm font-medium text-blue-600 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                    <i class="ri-login-circle-line mr-2"></i>
                    {{ __('Se connecter') }}
                </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open; if(!open) activeDropdown = null" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" @click="open = false">
                <i class="ri-home-line mr-2"></i>{{ __('Accueil') }}
            </x-responsive-nav-link>
            
            <!-- Mobile Dropdown Réalisations -->
            <div>
                <button 
                    @click="activeDropdown = activeDropdown === 'realisations' ? null : 'realisations'" 
                    class="w-full flex items-center justify-between pl-3 pr-4 py-2 border-l-4 text-left text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out {{ request()->routeIs('portfolio') || request()->routeIs('mobile-apps') ? 'border-indigo-400 dark:border-indigo-600 text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50' : 'border-transparent' }}"
                >
                    <span class="flex items-center">
                        <i class="ri-folder-line mr-2"></i>{{ __('Réalisations') }}
                    </span>
                    <svg class="h-5 w-5 transition-transform duration-200" :class="{'rotate-180': activeDropdown === 'realisations'}" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="activeDropdown === 'realisations'" x-transition class="pl-6 bg-gray-50 dark:bg-gray-800" style="display: none;">
                    <x-responsive-nav-link :href="route('portfolio')" :active="request()->routeIs('portfolio')" @click="open = false; activeDropdown = null">
                        <i class="ri-folder-line mr-2"></i>{{ __('Tous les projets') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('mobile-apps')" :active="request()->routeIs('mobile-apps')" @click="open = false; activeDropdown = null">
                        <i class="ri-smartphone-line mr-2"></i>{{ __('Apps Mobiles') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ route('portfolio') }}#web-projects" @click="open = false; activeDropdown = null">
                        <i class="ri-global-line mr-2"></i>{{ __('Projets Web') }}
                    </x-responsive-nav-link>
                </div>
            </div>

            <!-- Mobile Dropdown Services -->
            <div>
                <button 
                    @click="activeDropdown = activeDropdown === 'services' ? null : 'services'" 
                    class="w-full flex items-center justify-between pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out"
                >
                    <span class="flex items-center">
                        <i class="ri-service-line mr-2"></i>{{ __('Services') }}
                    </span>
                    <svg class="h-5 w-5 transition-transform duration-200" :class="{'rotate-180': activeDropdown === 'services'}" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="activeDropdown === 'services'" x-transition class="pl-6 bg-gray-50 dark:bg-gray-800" style="display: none;">
                    <x-responsive-nav-link :href="route('consultations.index')" :active="request()->routeIs('consultations.*')" @click="open = false; activeDropdown = null">
                        <i class="ri-video-chat-line mr-2"></i>{{ __('Consultation Vidéo') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="#" @click="open = false; activeDropdown = null">
                        <i class="ri-smartphone-line mr-2"></i>{{ __('Développement Mobile') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="#" @click="open = false; activeDropdown = null">
                        <i class="ri-global-line mr-2"></i>{{ __('Développement Web') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="#" @click="open = false; activeDropdown = null">
                        <i class="ri-palette-line mr-2"></i>{{ __('Design UI/UX') }}
                    </x-responsive-nav-link>
                </div>
            </div>
            
            <!-- Consultation mise en évidence -->
            <div class="px-3 py-2">
                <a href="{{ route('consultations.index') }}" 
                   @click="open = false"
                   class="flex items-center w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-3 rounded-lg font-semibold text-base hover:from-green-600 hover:to-emerald-700 transition-all duration-200">
                    <i class="ri-video-chat-line mr-3"></i>
                    {{ __('📞 Consultation Vidéo') }}
                </a>
            </div>
            
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')" @click="open = false">
                <i class="ri-mail-line mr-2"></i>{{ __('Contact') }}
            </x-responsive-nav-link>
            
            @auth
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" @click="open = false">
                <i class="ri-dashboard-line mr-2"></i>{{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.contacts')" :active="request()->routeIs('admin.contacts*')" @click="open = false">
                <i class="ri-contacts-line mr-2"></i>{{ __('Contacts') }}
                @php
                    $unreadCount = \App\Models\Contact::unread()->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $unreadCount }}</span>
                @endif
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.consultations')" :active="request()->routeIs('admin.consultations*')" @click="open = false">
                <i class="ri-calendar-line mr-2"></i>{{ __('Consultations') }}
                @php
                    $upcomingConsultations = \App\Models\Consultation::upcoming()->count();
                @endphp
                @if($upcomingConsultations > 0)
                    <span class="ml-1 bg-blue-500 text-white text-xs rounded-full px-2 py-1">{{ $upcomingConsultations }}</span>
                @endif
            </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" @click="open = false">
                    <i class="ri-user-line mr-2"></i>{{ __('Profil') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" @click="open = false">
                        <i class="ri-logout-circle-line mr-2"></i>{{ __('Se déconnecter') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('login')" @click="open = false">
                    <i class="ri-login-circle-line mr-2"></i>{{ __('Se connecter') }}
                </x-responsive-nav-link>
            </div>
        </div>
        @endauth
    </div>
</nav>