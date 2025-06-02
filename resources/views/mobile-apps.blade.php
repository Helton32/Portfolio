<x-app-layout>
    <section class="bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 p-6 transition-colors duration-300">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white sm:text-5xl mb-4">
                Mes <span class="text-blue-600 dark:text-blue-400">Applications Mobiles</span>
            </h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-600 dark:text-gray-300">
                Applications mobiles développées avec React Native, alliant innovation et performance technique
            </p>
        </div>

        <!-- Applications Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-1 xl:grid-cols-2 gap-8 max-w-7xl mx-auto">
            @foreach($apps as $app)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 @if($app['id'] === 'chatapp') lg:col-span-1 xl:col-span-2 @endif">
                <div class="bg-gradient-to-br {{ $app['color'] }} p-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold mb-2">{{ $app['icon'] }} {{ $app['name'] }}</h3>
                        <p class="text-opacity-90 text-lg">{{ $app['subtitle'] }}</p>
                    </div>
                </div>
                
                <div class="p-8">
                    <!-- Tech Stack -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($app['technologies'] as $tech)
                        <span class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ $tech }}</span>
                        @endforeach
                    </div>

                    <!-- Special Feature -->
                    @if(isset($app['special_feature']))
                    <div class="bg-gradient-to-r from-yellow-100 to-orange-100 border-l-4 border-yellow-500 p-4 mb-6 rounded-r-lg">
                        <p class="text-yellow-800 font-semibold">
                            ✨ {{ $app['special_feature'] }}
                        </p>
                    </div>
                    @endif

                    <div class="@if($app['id'] === 'chatapp') grid md:grid-cols-2 gap-8 @endif">
                        <!-- Features -->
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Fonctionnalités principales</h4>
                            <div class="space-y-3">
                                @foreach($app['features'] as $feature)
                                <div class="flex items-center text-gray-700">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                    <span>{{ $feature }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if($app['id'] === 'chatapp')
                        <!-- Games & Stats for ChatApp -->
                        <div>
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                @foreach($app['stats'] as $stat)
                                <div class="text-center bg-gray-50 p-4 rounded-lg">
                                    <div class="text-2xl font-bold text-pink-600">{{ $stat['number'] }}</div>
                                    <div class="text-sm text-gray-600 uppercase tracking-wide">{{ $stat['label'] }}</div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Games List -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-4 rounded-lg">
                                <h5 class="font-semibold text-gray-800 mb-3">🎮 Jeux disponibles</h5>
                                <div class="space-y-2 text-sm">
                                    @foreach($app['games'] as $game)
                                    <div class="flex items-center">
                                        <span class="mr-2">{{ $game['icon'] }}</span>
                                        <span>{{ $game['name'] }}</span>
                                        @if(isset($game['new']) && $game['new'])
                                        <span class="text-green-600 font-semibold ml-1">(nouveau!)</span>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @else
                        <!-- Stats for other apps -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            @foreach($app['stats'] as $stat)
                            <div class="text-center bg-gray-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-indigo-600">{{ $stat['number'] }}</div>
                                <div class="text-sm text-gray-600 uppercase tracking-wide">{{ $stat['label'] }}</div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Architecture -->
                    <div class="@if($app['id'] === 'cleanconnect') bg-blue-50 text-blue-800 text-blue-700 @elseif($app['id'] === 'sportapp') bg-green-50 text-green-800 text-green-700 @else bg-pink-50 text-pink-800 text-pink-700 @endif p-4 rounded-lg mb-6 @if($app['id'] === 'chatapp') mt-6 @endif">
                        <h4 class="font-semibold mb-2">
                            @if($app['id'] === 'cleanconnect') Architecture & Qualité
                            @elseif($app['id'] === 'sportapp') Architecture Backend  
                            @else Architecture Firebase
                            @endif
                        </h4>
                        <p class="text-sm leading-relaxed">
                            {{ $app['architecture'] }}
                        </p>
                    </div>

                    <!-- Links -->
                    <div class="flex gap-3">
                        <a href="{{ $app['github_url'] }}" class="flex-1 bg-gradient-to-r @if($app['id'] === 'cleanconnect') from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 @elseif($app['id'] === 'sportapp') from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 @else from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 @endif text-white py-3 px-4 rounded-lg text-center font-semibold transition duration-300">
                            Voir le Code
                        </a>
                        <a href="{{ $app['demo_url'] }}" class="flex-1 border-2 @if($app['id'] === 'cleanconnect') border-indigo-600 text-indigo-600 hover:bg-indigo-50 @elseif($app['id'] === 'sportapp') border-green-600 text-green-600 hover:bg-green-50 @else border-pink-600 text-pink-600 hover:bg-pink-50 @endif py-3 px-4 rounded-lg text-center font-semibold transition duration-300">
                            @if($app['id'] === 'sportapp') Guide Laravel @else Documentation @endif
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Technical Skills Summary -->
        <div class="max-w-4xl mx-auto mt-12 bg-gradient-to-r from-gray-50 to-white rounded-2xl p-8 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Compétences Techniques Démonstrées</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Développement Mobile</h3>
                    <p class="text-gray-600 text-sm">React Native, TypeScript, Redux Toolkit, Navigation</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">⚙️</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Backend & API</h3>
                    <p class="text-gray-600 text-sm">Laravel, Sanctum, Firebase, Pusher, Stripe</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">🚀</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">DevOps & Qualité</h3>
                    <p class="text-gray-600 text-sm">CI/CD, Tests automatisés, ESLint, Git Hooks</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="max-w-4xl mx-auto mt-12 text-center">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
                <h2 class="text-2xl font-bold mb-4">Intéressé par mes projets ?</h2>
                <p class="text-blue-100 mb-6">Discutons de votre prochain projet d'application mobile</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition duration-300">
                        Me Contacter
                    </a>
                    <a href="{{ route('portfolio') }}" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition duration-300">
                        Voir Plus de Projets
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .project-card:hover .project-header::before {
            transform: translateX(100px) rotate(45deg);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .grid > div {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .grid > div:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .grid > div:nth-child(3) {
            animation-delay: 0.4s;
        }
    </style>
</x-app-layout>
.92-.29 3.216.693.312-.266.693-.6.693-1.336 0-1.319-.988-2.8-2.8-2.8h-.462c-.542 0-1.022.188-1.414.517l-.707-.707c.586-.586 1.414-.93 2.332-.93h.462c2.447 0 4.4 1.953 4.4 4.4 0 1.226-.5 2.336-1.309 3.145z"/>
                        </svg>
                        <h3 class="text-xl font-bold">Code Source Disponible</h3>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Tous mes projets sont open source et disponibles sur GitHub
                    </p>
                    <a href="https://github.com/Helton32" target="_blank" class="inline-flex items-center bg-white text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        Visiter GitHub/Helton32
                    </a>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                        <div class="bg-gray-800 p-3 rounded-lg">
                            <div class="font-semibold text-blue-400">📱 Apps Mobiles</div>
                            <div class="text-gray-400">CleanConnect, SportApp, ChatApp</div>
                        </div>
                        <div class="bg-gray-800 p-3 rounded-lg">
                            <div class="font-semibold text-green-400">🌐 APIs Laravel</div>
                            <div class="text-gray-400">Backend robustes & sécurisés</div>
                        </div>
                        <div class="bg-gray-800 p-3 rounded-lg">
                            <div class="font-semibold text-purple-400">🛒 E-commerce</div>
                            <div class="text-gray-400">Solutions complètes</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>