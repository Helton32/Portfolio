<x-app-layout>
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl shadow-sm mb-8 p-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">
                Mes <span class="text-blue-600">Réalisations</span>
            </h1>
            <p class="max-w-3xl mx-auto text-xl text-gray-600 mb-6">
                Applications mobiles React Native et projets web Laravel développés avec passion et expertise technique
            </p>
            
            <!-- CTA Consultation -->
            <a href="{{ route('consultations.index') }}" 
               class="inline-flex items-center bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-green-600 hover:to-emerald-700 transition-all shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                Discutons de votre projet
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
            <div class="bg-white text-center p-6 rounded-xl shadow-sm">
                <div class="text-3xl font-bold text-blue-600 mb-2">3</div>
                <div class="text-sm text-gray-600">Apps Mobiles</div>
            </div>
            <div class="bg-white text-center p-6 rounded-xl shadow-sm">
                <div class="text-3xl font-bold text-green-600 mb-2">5+</div>
                <div class="text-sm text-gray-600">Sites Web</div>
            </div>
            <div class="bg-white text-center p-6 rounded-xl shadow-sm">
                <div class="text-3xl font-bold text-purple-600 mb-2">100%</div>
                <div class="text-sm text-gray-600">Clients Satisfaits</div>
            </div>
            <div class="bg-white text-center p-6 rounded-xl shadow-sm">
                <div class="text-3xl font-bold text-orange-600 mb-2">5+</div>
                <div class="text-sm text-gray-600">Années d'Exp.</div>
            </div>
        </div>
    </section>

    <!-- Applications Mobiles -->
    <section class="bg-white rounded-xl shadow-sm mb-8 p-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">📱 Applications Mobiles</h2>
            <p class="text-xl text-gray-600 mb-6">Développées avec React Native, TypeScript et Firebase</p>
            <a href="{{ route('mobile-apps') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                Voir tous les détails techniques →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- CleanConnect -->
            <div class="group bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('images/projects/mobile/cleanconnect-real.png') }}" 
                    alt="CleanConnect - App de nettoyage" 
                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🧚‍♀️ Services</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="bg-white/90 text-gray-900 px-2 py-1 rounded text-xs font-medium">React Native</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">CleanConnect</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Plateforme de mise en relation pour services de nettoyage avec thème magique. 
                        Chat temps réel, paiements Stripe, géolocalisation.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs">React Native</span>
                        <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs">Laravel</span>
                        <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs">Stripe</span>
                        <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs">Pusher</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <a href="https://github.com/Helton32/CleanConnectApp" target="_blank" 
                           class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            GitHub
                        </a>
                        <span class="text-xs text-gray-500">Laravel + React Native</span>
                    </div>
                </div>
            </div>

            <!-- SportApp -->
            <div class="group bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop&crop=center" 
                         alt="SportApp - Application fitness" 
                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🏃‍♂️ Fitness</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="bg-white/90 text-gray-900 px-2 py-1 rounded text-xs font-medium">TypeScript</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">SportApp</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Application de gestion sportive et suivi fitness. Profils utilisateurs, 
                        suivi des données corporelles, indicateurs de progression.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">React Native</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">TypeScript</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Laravel API</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Sanctum</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <a href="https://github.com/Helton32/Sport" target="_blank" 
                           class="text-green-600 hover:text-green-800 font-semibold text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            GitHub
                        </a>
                        <span class="text-xs text-gray-500">API Laravel + Mobile</span>
                    </div>
                </div>
            </div>

            <!-- ChatApp -->
            <div class="group bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300">
                <div class="relative overflow-hidden">
                    <div class="flex space-x-1 h-48">
                        <img src="{{ asset('images/projects/mobile/chatapp-login.png') }}" 
                             alt="ChatApp Login" 
                             class="w-1/4 h-full object-cover rounded-l opacity-80 group-hover:opacity-100 transition-opacity duration-300">
                        <img src="{{ asset('images/projects/mobile/chatapp-profile.png') }}" 
                             alt="ChatApp Profile" 
                             class="w-1/4 h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-300">
                        <img src="{{ asset('images/projects/mobile/chatapp-friends.png') }}" 
                             alt="ChatApp Friends" 
                             class="w-1/2 h-full object-cover rounded-r group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-pink-600 text-white px-3 py-1 rounded-full text-sm font-semibold">💬 Chat + Jeux</span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="bg-white/90 text-gray-900 px-2 py-1 rounded text-xs font-medium">Firebase</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">ChatApp</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Messagerie instantanée révolutionnaire avec 5 mini-jeux multijoueurs intégrés. 
                        Tic Tac Toe, Puissance 4, Snake et plus !
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded text-xs">React Native</span>
                        <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded text-xs">Firebase</span>
                        <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded text-xs">Redux</span>
                        <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded text-xs">Firestore</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <a href="https://github.com/Helton32/chatapp" target="_blank" 
                           class="text-pink-600 hover:text-pink-800 font-semibold text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            GitHub
                        </a>
                        <span class="text-xs text-gray-500">5 Jeux Intégrés</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-sm p-8 text-white text-center">
        <h2 class="text-3xl font-bold mb-4">💬 Votre Projet Vous Intéresse ?</h2>
        <p class="text-xl mb-8 opacity-90">
            Discutons de votre projet lors d'une consultation vidéo WhatsApp personnalisée
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('consultations.index') }}" 
               class="inline-flex items-center bg-white text-green-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-gray-50 transition-all shadow-lg">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                Réserver une consultation
            </a>
            <a href="{{ route('contact') }}" 
               class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white hover:text-green-600 transition-all">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Contact gratuit
            </a>
        </div>
        
        <div class="mt-6 text-sm opacity-75">
            📧 halick@yalink.fr • 📱 +33 7 48 66 28 87
        </div>
    </section>
</x-app-layout>
