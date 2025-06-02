<x-app-layout>
    <!-- Contact Section -->
    <section class="pt-12 pb-20 bg-white dark:bg-gray-800 rounded-xl shadow-sm mb-6 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white sm:text-5xl mb-4">
                    Contactez <span class="text-blue-600 dark:text-blue-400">Halick</span>
                </h1>
                <p class="max-w-2xl mx-auto text-xl text-gray-600 dark:text-gray-300">
                    Discutons de votre projet d'application mobile ou site Laravel ensemble
                </p>
            </div>

            @if(session('success'))
            <div class="max-w-2xl mx-auto mb-8">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                <!-- Contact Information -->
                <div class="bg-white dark:bg-gray-700 rounded-lg shadow-lg p-8 md:p-10 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">💼 Mes coordonnées</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                                    <i class="ri-mail-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Email Professionnel</h3>
                                <p class="mt-1 text-gray-600">mekde@hotmail.fr</p>
                                <p class="text-sm text-gray-500">Réponse sous 24-48h</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-100 text-green-600">
                                    <i class="ri-smartphone-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Spécialisations</h3>
                                <p class="mt-1 text-gray-600">
                                    📱 Applications React Native<br>
                                    🌐 Sites Web Laravel<br>
                                    ☁️ APIs & Services Cloud
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-purple-100 text-purple-600">
                                    <i class="ri-time-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Disponibilité</h3>
                                <p class="mt-1 text-gray-600">
                                    Disponible pour nouveaux projets<br>
                                    <span class="text-green-600 font-medium">🟢 Ouvert aux collaborations</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-orange-100 text-orange-600">
                                    <i class="ri-code-s-slash-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Projets Récents</h3>
                                <p class="mt-1 text-gray-600">
                                    CleanConnect (React Native + Laravel)<br>
                                    ChatApp avec 5 jeux intégrés<br>
                                    SportApp avec API backend
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">🔗 Mes réalisations</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <a href="{{ route('portfolio') }}" class="text-blue-600 hover:text-blue-800 font-medium text-center py-2 px-3 border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                                📂 Portfolio
                            </a>
                            <a href="{{ route('mobile-apps') }}" class="text-purple-600 hover:text-purple-800 font-medium text-center py-2 px-3 border border-purple-200 rounded-lg hover:bg-purple-50 transition">
                                📱 Apps Mobiles
                            </a>
                            <a href="https://github.com/Helton32" target="_blank" class="text-gray-600 hover:text-gray-800 font-medium text-center py-2 px-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                💻 GitHub
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white dark:bg-gray-700 rounded-lg shadow-lg p-8 md:p-10 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">📧 Envoyez-moi un message</h2>
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom complet *</label>
                            <div class="mt-1">
                                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Votre nom complet" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('name') border-red-500 @enderror" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                            <div class="mt-1">
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="votre.email@exemple.com" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('email') border-red-500 @enderror" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <div class="mt-1">
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+33 6 12 34 56 78" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="company" class="block text-sm font-medium text-gray-700">Entreprise / Projet</label>
                            <div class="mt-1">
                                <input type="text" name="company" id="company" value="{{ old('company') }}" placeholder="Nom de votre entreprise ou projet" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('company') border-red-500 @enderror">
                                @error('company')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700">Sujet *</label>
                            <div class="mt-1">
                                <select name="subject" id="subject" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('subject') border-red-500 @enderror" required>
                                    <option value="">Choisissez un sujet</option>
                                    <option value="Application Mobile React Native" {{ old('subject') == 'Application Mobile React Native' ? 'selected' : '' }}>📱 Application Mobile React Native</option>
                                    <option value="Site Web Laravel" {{ old('subject') == 'Site Web Laravel' ? 'selected' : '' }}>🌐 Site Web Laravel</option>
                                    <option value="API Backend" {{ old('subject') == 'API Backend' ? 'selected' : '' }}>⚙️ API Backend</option>
                                    <option value="E-commerce" {{ old('subject') == 'E-commerce' ? 'selected' : '' }}>🛒 E-commerce</option>
                                    <option value="Maintenance / Support" {{ old('subject') == 'Maintenance / Support' ? 'selected' : '' }}>🔧 Maintenance / Support</option>
                                    <option value="Collaboration" {{ old('subject') == 'Collaboration' ? 'selected' : '' }}>🤝 Collaboration</option>
                                    <option value="Autre" {{ old('subject') == 'Autre' ? 'selected' : '' }}>💬 Autre demande</option>
                                </select>
                                @error('subject')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message *</label>
                            <div class="mt-1">
                                <textarea id="message" name="message" rows="6" placeholder="Décrivez votre projet, vos besoins, votre budget approximatif, vos délais..." class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md @error('message') border-red-500 @enderror" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                💡 Plus vous serez précis, plus je pourrai vous proposer une solution adaptée !
                            </p>
                        </div>

                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">
                                        🚀 Pourquoi me choisir ?
                                    </h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <ul class="list-disc list-inside space-y-1">
                                            <li>Expertise React Native & Laravel confirmée</li>
                                            <li>Portfolio avec projets réels et innovants</li>
                                            <li>Code de qualité avec tests automatisés</li>
                                            <li>Suivi personnalisé et communication transparente</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="w-full inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Envoyer ma demande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12 bg-gray-50 rounded-xl shadow-sm mb-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900">❓ Questions Fréquentes</h2>
                <p class="mt-4 text-gray-600">Tout ce que vous devez savoir avant de me contacter</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">⏱️ Quels sont vos délais de réalisation ?</h3>
                    <p class="text-gray-600">Les délais varient selon la complexité : 2-4 semaines pour une app mobile simple, 4-8 semaines pour un projet complexe avec backend Laravel.</p>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">💰 Comment établissez-vous vos tarifs ?</h3>
                    <p class="text-gray-600">Les tarifs sont calculés selon la complexité, les fonctionnalités demandées et les délais. Je propose toujours un devis détaillé et transparent.</p>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">🔧 Proposez-vous de la maintenance ?</h3>
                    <p class="text-gray-600">Oui, je propose des contrats de maintenance pour assurer la sécurité, les mises à jour et l'évolution de vos applications.</p>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">📱 Développez-vous pour iOS ET Android ?</h3>
                    <p class="text-gray-600">Avec React Native, je développe une seule fois pour les deux plateformes, ce qui optimise les coûts et les délais.</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
