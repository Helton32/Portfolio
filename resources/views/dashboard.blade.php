<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Bienvenue, {{ Auth::user()->name }} !</h3>
                    <p class="mb-2">Depuis ce tableau de bord, vous pouvez gérer tous les aspects de votre portfolio :</p>
                    <ul class="list-disc list-inside ml-4 mb-4">
                        <li>Ajouter, modifier ou supprimer des projets</li>
                        <li>Personnaliser l'arrière-plan du site</li>
                        <li>Gérer votre profil et vos identifiants</li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Gestion des projets -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="ri-folder-line mr-2 text-blue-500"></i>Projets
                        </h3>
                        <p class="text-gray-600 mb-4">Gérez vos projets et réalisations qui seront affichés dans votre portfolio.</p>
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('portfolio') }}" class="inline-block w-full text-center bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded transition-colors">
                                Voir tous les projets
                            </a>
                            <a href="{{ route('projects.create') }}" class="inline-block w-full text-center bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded transition-colors">
                                Ajouter un projet
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Gestion des arrière-plans -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="ri-image-line mr-2 text-purple-500"></i>Arrière-plans
                        </h3>
                        <p class="text-gray-600 mb-4">Personnalisez l'apparence de votre site en changeant l'image d'arrière-plan.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.backgrounds') }}" class="inline-block w-full text-center bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded transition-colors">
                                Gérer les arrière-plans
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profil utilisateur -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="ri-user-line mr-2 text-amber-500"></i>Profil
                        </h3>
                        <p class="text-gray-600 mb-4">Mettez à jour vos informations personnelles et vos identifiants de connexion.</p>
                        <div class="mt-4">
                            <a href="{{ route('profile.edit') }}" class="inline-block w-full text-center bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded transition-colors">
                                Modifier le profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
