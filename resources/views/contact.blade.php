<x-app-layout>
    <!-- Contact Section -->
    <section class="pt-12 pb-20 bg-white rounded-xl shadow-sm mb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">
                    Contactez <span class="text-blue-600">Yalink</span>
                </h1>
                <p class="max-w-2xl mx-auto text-xl text-gray-600">
                    Discutons de votre projet ensemble
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Nos coordonnées</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                                    <i class="ri-map-pin-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Adresse</h3>
                                <p class="mt-1 text-gray-600">
                                    123 Avenue de l'Innovation<br>
                                    75000 Paris, France
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                                    <i class="ri-phone-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Téléphone</h3>
                                <p class="mt-1 text-gray-600">+33 (0)1 23 45 67 89</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                                    <i class="ri-mail-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Email</h3>
                                <p class="mt-1 text-gray-600">contact@yalink.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                                    <i class="ri-time-line text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">Horaires</h3>
                                <p class="mt-1 text-gray-600">
                                    Lundi - Vendredi : 9h - 18h<br>
                                    Samedi - Dimanche : Fermé
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Suivez-nous</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition">
                                <i class="ri-facebook-fill text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition">
                                <i class="ri-twitter-fill text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition">
                                <i class="ri-linkedin-fill text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition">
                                <i class="ri-instagram-fill text-2xl"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-lg p-8 md:p-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Envoyez-nous un message</h2>
                    
                    <form class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                            <div class="mt-1">
                                <input type="text" name="name" id="name" placeholder="Votre nom" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                            </div>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <div class="mt-1">
                                <input type="email" name="email" id="email" placeholder="Votre adresse e-mail" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <div class="mt-1">
                                <input type="tel" name="phone" id="phone" placeholder="Votre numéro de téléphone" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <div class="mt-1">
                                <textarea id="message" name="message" rows="6" placeholder="Décrivez votre projet..." class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required></textarea>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="w-full inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                                Envoyer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-12 bg-white rounded-xl shadow-sm mb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg h-96">
                <!-- Here you would typically integrate Google Maps or another map provider -->
                <div class="w-full h-full flex items-center justify-center">
                    <div class="text-center p-6">
                        <i class="ri-map-pin-2-fill text-6xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900">Notre emplacement</h3>
                        <p class="text-gray-600 mt-2">123 Avenue de l'Innovation, 75000 Paris</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
