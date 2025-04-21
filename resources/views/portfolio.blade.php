<x-app-layout>
    <section class="bg-white rounded-xl shadow-sm mb-6 p-6">
        <div class="text-center mb-5">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">
                Nos <span class="text-blue-600">Réalisations</span>
            </h1>
            <p class="max-w-2xl mx-auto text-xl text-gray-600">
                Découvrez quelques-uns de nos projets emblématiques
            </p>
        </div>
        
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        @auth
        <div class="text-center mb-8">
            <a href="{{ route('projects.create') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 transition mr-3">
                <i class="ri-add-line mr-2"></i> Ajouter un projet
            </a>
            <a href="{{ route('admin.backgrounds') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                <i class="ri-image-edit-line mr-2"></i> Gérer l'arrière-plan
            </a>
        </div>
        @endauth
        
        <div class="text-center mb-8">
            <div class="inline-flex flex-wrap justify-center gap-2">
                <button class="px-4 py-2 rounded-full bg-blue-600 text-white font-medium transition hover:bg-blue-700 filter-button active" data-filter="all">
                    Tous
                </button>
                
                @php
                    $categories = isset($projects) ? $projects->pluck('category')->unique()->filter() : collect(['mobile', 'web', 'ecommerce']);
                @endphp
                
                @foreach($categories as $category)
                    <button class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 font-medium transition hover:bg-gray-300 filter-button" data-filter="{{ $category }}">
                        @if($category == 'mobile')
                            Applications mobiles
                        @elseif($category == 'web')
                            Sites web
                        @elseif($category == 'ecommerce')
                            E-commerce
                        @else
                            {{ ucfirst($category) }}
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(isset($projects) && $projects->count() > 0)
                @foreach($projects as $project)
                    <div class="portfolio-item-container" data-category="{{ $project->category }}">
                        <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                            <div class="relative">
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-56 object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                                <div class="absolute bottom-0 left-0 p-6 text-white">
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">
                                        @if($project->category == 'mobile')
                                            Application Mobile
                                        @elseif($project->category == 'web')
                                            Site Web
                                        @elseif($project->category == 'ecommerce')
                                            E-commerce
                                        @else
                                            {{ ucfirst($project->category) }}
                                        @endif
                                    </span>
                                    <h3 class="text-xl font-bold mb-1">{{ $project->title }}</h3>
                                    <p class="text-gray-200 mb-2">{{ Str::limit($project->description, 80) }}</p>
                                    
                                    @if($project->technologies)
                                        <div class="flex flex-wrap gap-1 mt-2">
                                            @foreach($project->getTechnologiesArrayAttribute() as $tech)
                                                <span class="bg-gray-700 text-gray-200 px-2 py-1 rounded text-xs">{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="p-4 flex justify-between items-center">
                                <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    Voir les détails
                                </a>
                                
                                @auth
                                <div class="flex gap-2">
                                    <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                        <i class="ri-edit-line mr-1"></i> Éditer
                                    </a>
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet?')">
                                            <i class="ri-delete-bin-line mr-1"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Default projects when database is empty -->
                <div class="portfolio-item-container" data-category="mobile">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-mobile.jpg') }}" alt="FoodDelivery Pro" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=FoodDelivery+Pro'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">Application Mobile</span>
                                <h3 class="text-xl font-bold mb-1">FoodDelivery Pro</h3>
                                <p class="text-gray-200">Application de livraison de repas pour restaurants (iOS & Android)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item-container" data-category="web">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-web.jpg') }}" alt="SmartConnect" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=SmartConnect'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">Site Web</span>
                                <h3 class="text-xl font-bold mb-1">SmartConnect</h3>
                                <p class="text-gray-200">Plateforme IoT pour la gestion de thermostats connectés</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item-container" data-category="mobile">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-mobile2.jpg') }}" alt="MedicalApp" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=MedicalApp'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">Application Mobile</span>
                                <h3 class="text-xl font-bold mb-1">MedicalApp</h3>
                                <p class="text-gray-200">Solution de gestion de rendez-vous médicaux pour iOS et Android</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item-container" data-category="web">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-web2.jpg') }}" alt="TaskManager Enterprise" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=TaskManager+Enterprise'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">Application Web</span>
                                <h3 class="text-xl font-bold mb-1">TaskManager Enterprise</h3>
                                <p class="text-gray-200">Application de gestion de projets pour grandes entreprises</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item-container" data-category="ecommerce">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-ecommerce.jpg') }}" alt="E-Shop Premium" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=E-Shop+Premium'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">E-commerce</span>
                                <h3 class="text-xl font-bold mb-1">E-Shop Premium</h3>
                                <p class="text-gray-200">Plateforme e-commerce complète avec application mobile</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item-container" data-category="mobile">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition duration-300 transform hover:-translate-y-2 hover:shadow-lg">
                        <div class="relative">
                            <img src="{{ asset('images/portfolio/default-mobile3.jpg') }}" alt="Fitness Tracker" class="w-full h-56 object-cover" onerror="this.src='https://via.placeholder.com/400x250?text=Fitness+Tracker'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white mb-2">Application Mobile</span>
                                <h3 class="text-xl font-bold mb-1">Fitness Tracker</h3>
                                <p class="text-gray-200">Application de suivi sportif avec analyses personnalisées</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="bg-white rounded-xl shadow-sm mb-6 p-6">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-gray-900">Ce que nos clients disent de nous</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-6 rounded-xl shadow-sm relative">
                <div class="absolute top-4 left-4 text-blue-600 opacity-10 text-6xl font-serif">"</div>
                <div class="relative z-10">
                    <p class="text-gray-700 italic mb-6">
                        "Yalink a parfaitement compris nos besoins et a livré une application qui dépasse toutes nos attentes. Leur expertise en développement mobile a été cruciale pour le succès de notre projet."
                    </p>
                    <div class="flex items-center">
                        <img src="{{ asset('images/profile/client1.jpg') }}" alt="Client 1" class="w-12 h-12 rounded-full mr-4" onerror="this.src='{{ asset('images/profile/default-avatar.jpg') }}'">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">Marie Dupont</h4>
                            <p class="text-blue-600">Directrice Marketing, RestauGroup</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-xl shadow-sm relative">
                <div class="absolute top-4 left-4 text-blue-600 opacity-10 text-6xl font-serif">"</div>
                <div class="relative z-10">
                    <p class="text-gray-700 italic mb-6">
                        "La réactivité et le professionnalisme de l'équipe Yalink ont fait toute la différence. Notre site e-commerce a vu ses conversions augmenter de 45% dès le premier mois après le lancement."
                    </p>
                    <div class="flex items-center">
                        <img src="{{ asset('images/profile/client2.jpg') }}" alt="Client 2" class="w-12 h-12 rounded-full mr-4" onerror="this.src='{{ asset('images/profile/default-avatar.jpg') }}'">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">Jean Bernard</h4>
                            <p class="text-blue-600">CEO, FashionStore</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-xl shadow-sm relative">
                <div class="absolute top-4 left-4 text-blue-600 opacity-10 text-6xl font-serif">"</div>
                <div class="relative z-10">
                    <p class="text-gray-700 italic mb-6">
                        "L'accompagnement de Yalink a été déterminant dans notre transformation digitale. Leur expertise technique combinée à leur vision stratégique a fait de notre application un véritable succès."
                    </p>
                    <div class="flex items-center">
                        <img src="{{ asset('images/profile/client3.jpg') }}" alt="Client 3" class="w-12 h-12 rounded-full mr-4" onerror="this.src='{{ asset('images/profile/default-avatar.jpg') }}'">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">Sophie Leroy</h4>
                            <p class="text-blue-600">CTO, MedTech Solutions</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-6 rounded-xl shadow-sm relative">
                <div class="absolute top-4 left-4 text-blue-600 opacity-10 text-6xl font-serif">"</div>
                <div class="relative z-10">
                    <p class="text-gray-700 italic mb-6">
                        "Ce qui distingue Yalink des autres prestataires, c'est leur capacité à comprendre les enjeux business derrière les aspects techniques. Ils ont été de véritables partenaires dans notre projet."
                    </p>
                    <div class="flex items-center">
                        <img src="{{ asset('images/profile/client4.jpg') }}" alt="Client 4" class="w-12 h-12 rounded-full mr-4" onerror="this.src='{{ asset('images/profile/default-avatar.jpg') }}'">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">Paul Martin</h4>
                            <p class="text-blue-600">Directeur Digital, ThermoConnect</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-md overflow-hidden mb-6">
        <div class="max-w-7xl mx-auto py-12 px-6 lg:px-8 text-center text-white">
            <h2 class="text-3xl font-extrabold mb-4">Vous avez un projet ?</h2>
            <p class="text-xl text-blue-100 mb-8">Discutons ensemble de vos besoins et objectifs</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-100 md:py-4 md:text-lg md:px-10 transition transform hover:scale-105">
                Contactez-nous
            </a>
        </div>
    </section>

    <!-- Portfolio filtering script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-button');
            const portfolioItems = document.querySelectorAll('.portfolio-item-container');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active');
                        btn.classList.remove('bg-blue-600');
                        btn.classList.remove('text-white');
                        btn.classList.add('bg-gray-200');
                        btn.classList.add('text-gray-700');
                    });
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    this.classList.remove('bg-gray-200');
                    this.classList.remove('text-gray-700');
                    this.classList.add('bg-blue-600');
                    this.classList.add('text-white');
                    
                    // Filter items
                    portfolioItems.forEach(item => {
                        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>
