<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <!-- Header du projet -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
            <div class="relative">
                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-64 md:h-80 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                
                <!-- Badge catégorie -->
                <div class="absolute top-6 left-6">
                    @if($project->category == 'mobile')
                        <span class="inline-block px-4 py-2 text-sm font-semibold rounded-full bg-blue-600 text-white">
                            📱 Application Mobile
                        </span>
                    @elseif($project->category == 'web')
                        <span class="inline-block px-4 py-2 text-sm font-semibold rounded-full bg-green-600 text-white">
                            🌐 Site Laravel
                        </span>
                    @elseif($project->category == 'ecommerce')
                        <span class="inline-block px-4 py-2 text-sm font-semibold rounded-full bg-purple-600 text-white">
                            🛒 E-commerce
                        </span>
                    @endif
                </div>
                
                <!-- Date de completion -->
                @if($project->completion_date)
                <div class="absolute top-6 right-6">
                    <span class="inline-block px-3 py-1 text-sm rounded-lg bg-black/50 text-white">
                        @if(is_object($project->completion_date) && method_exists($project->completion_date, 'format'))
                            {{ $project->completion_date->format('F Y') }}
                        @else
                            {{ $project->completion_date }}
                        @endif
                    </span>
                </div>
                @endif
                
                <div class="absolute bottom-6 left-6 text-white">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $project->title }}</h1>
                    @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="inline-flex items-center text-blue-200 hover:text-white transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Voir le projet en ligne
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Contenu principal -->
            <div class="md:col-span-2">
                <!-- Description -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Description du projet</h2>
                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>

                <!-- Fonctionnalités spéciales selon le type -->
                @if($project->category == 'mobile')
                <div class="bg-blue-50 rounded-xl p-6 mb-6 border border-blue-100">
                    <h3 class="text-xl font-bold text-blue-900 mb-4">📱 Spécificités Mobile</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-semibold text-blue-800 mb-2">Plateformes</h4>
                            <div class="text-blue-700">
                                <div>✓ iOS (React Native)</div>
                                <div>✓ Android (React Native)</div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-blue-800 mb-2">Architecture</h4>
                            <div class="text-blue-700">
                                <div>✓ Redux pour l'état global</div>
                                <div>✓ Navigation cross-platform</div>
                                <div>✓ API REST intégrée</div>
                            </div>
                        </div>
                    </div>
                </div>
                @elseif($project->category == 'web')
                <div class="bg-green-50 rounded-xl p-6 mb-6 border border-green-100">
                    <h3 class="text-xl font-bold text-green-900 mb-4">🌐 Spécificités Laravel</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-semibold text-green-800 mb-2">Backend</h4>
                            <div class="text-green-700">
                                <div>✓ Laravel Framework</div>
                                <div>✓ API RESTful</div>
                                <div>✓ Authentification sécurisée</div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-800 mb-2">Base de données</h4>
                            <div class="text-green-700">
                                <div>✓ MySQL optimisé</div>
                                <div>✓ Migrations & Seeders</div>
                                <div>✓ Relations Eloquent</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Galerie d'images (placeholder) -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Aperçus du projet</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @for($i = 1; $i <= 6; $i++)
                        <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                            <span class="text-gray-400">Capture {{ $i }}</span>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Technologies -->
                @if($project->technologies)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">🛠️ Technologies utilisées</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->getTechnologiesArrayAttribute() as $tech)
                            <span class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                {{ trim($tech) }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Informations du projet -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">📋 Informations</h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-gray-600 text-sm">Catégorie</span>
                            <div class="font-medium">
                                @if($project->category == 'mobile')
                                    Application Mobile
                                @elseif($project->category == 'web')
                                    Site Web Laravel
                                @elseif($project->category == 'ecommerce')
                                    E-commerce
                                @else
                                    {{ ucfirst($project->category) }}
                                @endif
                            </div>
                        </div>
                        
                        @if($project->completion_date)
                        <div>
                            <span class="text-gray-600 text-sm">Date de completion</span>
                            <div class="font-medium">
                                @if(is_object($project->completion_date) && method_exists($project->completion_date, 'format'))
                                    {{ $project->completion_date->format('d F Y') }}
                                @else
                                    {{ $project->completion_date }}
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        <div>
                            <span class="text-gray-600 text-sm">Statut</span>
                            <div class="font-medium text-green-600">✅ Terminé</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">🚀 Actions</h3>
                    <div class="space-y-3">
                        @if($project->url)
                        <a href="{{ $project->url }}" target="_blank" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-medium transition duration-300 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                            Voir le projet
                        </a>
                        @endif
                        
                        <a href="{{ route('portfolio') }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg font-medium transition duration-300 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Retour au portfolio
                        </a>
                        
                        @auth
                        <a href="{{ route('projects.edit', $project) }}" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg font-medium transition duration-300 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Modifier
                        </a>
                        @endauth
                    </div>
                </div>

                <!-- Contact CTA -->
                <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl p-6 text-white text-center">
                    <h3 class="text-lg font-bold mb-2">Projet similaire ?</h3>
                    <p class="text-blue-100 text-sm mb-4">Contactez-moi pour discuter de votre projet</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-blue-600 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Me contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
