<x-app-layout>
    <div class="py-6">
        <!-- Hero Section -->
        <section class="bg-white rounded-xl shadow-sm mb-6 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 md:pr-10">
                        <p class="text-blue-600 font-semibold mb-2">Bienvenue chez</p>
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                            <span class="text-blue-600">Yalink</span> - Experts en développement mobile et web
                        </h1>
                        <p class="text-lg text-gray-600 mb-8">
                            Yalink est une entreprise spécialisée dans le développement d'applications mobiles pour Android et iOS, ainsi que dans la création de sites et applications web innovantes. Notre équipe d'experts crée des solutions sur mesure, performantes et sécurisées pour répondre à tous vos besoins digitaux.
                        </p>
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                            <a href="{{ route('services') }}" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                                Nos services
                            </a>
                            <a href="{{ route('portfolio') }}" class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 transition">
                                Nos réalisations
                            </a>
                        </div>
                    </div>
                    <div class="md:w-1/2 mt-10 md:mt-0">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl"></div>
                            <img class="relative rounded-3xl shadow-lg" src="https://placehold.co/600x400/FFFFFF/0096FF/png?text=Yalink" alt="Yalink">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="bg-white rounded-xl shadow-sm mb-6 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                        Pourquoi choisir Yalink ?
                    </h2>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                        Des solutions digitales adaptées à vos besoins
                    </p>
                </div>
                <div class="mt-10">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-blue-50 p-6 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mb-4">
                                <i class="ri-smartphone-line text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Applications mobiles</h3>
                            <p class="text-gray-600">
                                Développement natif iOS et Android ou cross-platform avec React Native et Flutter.
                            </p>
                        </div>
                        <div class="bg-blue-50 p-6 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mb-4">
                                <i class="ri-code-s-slash-line text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Développement web</h3>
                            <p class="text-gray-600">
                                Sites vitrines, applications web complexes et plateformes e-commerce personnalisées.
                            </p>
                        </div>
                        <div class="bg-blue-50 p-6 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mb-4">
                                <i class="ri-customer-service-2-line text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Support et maintenance</h3>
                            <p class="text-gray-600">
                                Accompagnement continu, mise à jour et évolution de vos applications.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonial Section -->
        <section class="bg-blue-600 rounded-xl shadow-sm mb-6 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                        Ils nous font confiance
                    </h2>
                </div>
                <div class="max-w-3xl mx-auto text-center">
                    <blockquote>
                        <p class="text-xl font-medium text-white italic">
                            "Yalink a transformé notre vision en une solution digitale performante qui a dépassé toutes nos attentes. Leur expertise technique et leur approche collaborative ont fait toute la différence."
                        </p>
                        <footer class="mt-8">
                            <div class="md:flex md:items-center md:justify-center">
                                <div class="mt-3 text-center md:mt-0 md:flex md:items-center">
                                    <div class="text-base font-medium text-white">Sophie Leroy</div>
                                    <svg class="hidden md:block mx-1 h-5 w-5 text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M11 0h3L9 20H6l5-20z" />
                                    </svg>
                                    <div class="text-base font-medium text-blue-200">Directrice, MedTech Solutions</div>
                                </div>
                            </div>
                        </footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-white rounded-xl shadow-sm mb-6 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                <div class="bg-blue-50 rounded-2xl px-6 py-10 md:py-16 md:px-12 shadow-lg">
                    <div class="max-w-3xl mx-auto text-center">
                        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                            Prêt à concrétiser votre projet digital ?
                        </h2>
                        <p class="mt-5 text-xl text-gray-600">
                            Discutons ensemble de vos besoins et objectifs pour trouver la solution la plus adaptée.
                        </p>
                        <div class="mt-8">
                            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                                Contactez-nous
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
