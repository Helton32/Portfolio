<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Vidéo WhatsApp - {{ config('app.name') }}</title>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .slot-btn.selected { background: #3b82f6; color: white; border-color: #3b82f6; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">💬 Consultation Vidéo WhatsApp</h1>
                <p class="text-xl text-gray-600">Réservez votre consultation personnalisée avec Halick</p>
                <div class="mt-4 flex justify-center items-center gap-4 text-sm text-gray-500">
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        Paiement sécurisé Stripe
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                        Appel vidéo WhatsApp
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
                        Expertise garantie
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Étapes -->
        <div class="flex justify-center mb-8">
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-semibold">1</div>
                    <span class="ml-2 text-sm font-medium">Choisir</span>
                </div>
                <div class="w-8 border-t border-gray-300"></div>
                <div class="flex items-center">
                    <div id="step-2" class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-semibold">2</div>
                    <span class="ml-2 text-sm font-medium">Réserver</span>
                </div>
                <div class="w-8 border-t border-gray-300"></div>
                <div class="flex items-center">
                    <div id="step-3" class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-semibold">3</div>
                    <span class="ml-2 text-sm font-medium">Payer</span>
                </div>
            </div>
        </div>

        <!-- Types de consultation -->
        <div id="consultation-types" class="grid md:grid-cols-3 gap-8 mb-12">
            @foreach($consultationTypes as $type)
            <div class="consultation-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 {{ $type['popular'] ?? false ? 'ring-2 ring-blue-500' : '' }}"
                 data-type="{{ $type['id'] }}" data-price="{{ $type['price'] }}" data-name="{{ $type['name'] }}">
                @if($type['popular'] ?? false)
                <div class="bg-blue-500 text-white text-center py-2 text-sm font-semibold">
                    ⭐ POPULAIRE
                </div>
                @endif
                
                <div class="bg-gradient-to-br {{ $type['color'] }} p-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative z-10 text-center">
                        <div class="text-6xl mb-4">{{ $type['icon'] }}</div>
                        <h3 class="text-2xl font-bold mb-2">{{ $type['name'] }}</h3>
                        <p class="text-lg opacity-90">{{ $type['duration'] }}</p>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="text-4xl font-bold text-gray-900">{{ number_format($type['price'] / 100, 0) }}€</div>
                        <p class="text-gray-600 mt-2">{{ $type['description'] }}</p>
                    </div>
                    
                    <ul class="space-y-3 mb-8">
                        @foreach($type['features'] as $feature)
                        <li class="flex items-start">
                            <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    
                    <button onclick="selectConsultation('{{ $type['id'] }}')" 
                            class="w-full bg-gradient-to-r {{ $type['color'] }} text-white py-3 px-6 rounded-lg font-semibold hover:shadow-lg transition-all duration-200">
                        Choisir cette consultation
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Formulaire de réservation -->
        <div id="reservation-form" class="bg-white rounded-2xl shadow-xl p-8 hidden">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold">📅 Réserver votre consultation</h2>
                <button onclick="backToSelection()" class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Changer de consultation
                </button>
            </div>
            
            <form id="consultation-form" class="space-y-6">
                <input type="hidden" id="selected-consultation" name="consultation_type">
                
                <!-- Informations personnelles -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                        <input type="text" name="client_name" required 
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="client_email" required 
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Numéro WhatsApp * 
                        <span class="text-sm text-gray-500">(format international, ex: +33123456789)</span>
                    </label>
                    <input type="tel" name="client_phone" required placeholder="+33123456789"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Ce numéro sera utilisé pour l'appel vidéo WhatsApp</p>
                </div>

                <!-- Sélection de créneau -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Choisir un créneau *</label>
                    <div class="grid gap-4">
                        @foreach($availableSlots as $day)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">{{ $day['label'] }}</h4>
                            <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                                @foreach($day['slots'] as $slot)
                                <button type="button" onclick="selectSlot('{{ $slot['value'] }}')" 
                                        class="slot-btn px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-blue-50 hover:border-blue-300 transition-all">
                                    {{ $slot['label'] }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="selected_slot" id="selected-slot" required>
                </div>

                <!-- Description du projet -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description de votre projet *</label>
                    <textarea name="project_description" rows="4" required placeholder="Décrivez brièvement votre projet, vos besoins, vos questions..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Plus vous êtes précis, plus notre consultation sera productive !</p>
                </div>

                <!-- Résumé -->
                <div id="consultation-summary" class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-200 hidden">
                    <h3 class="font-semibold text-gray-900 mb-4">📋 Résumé de votre réservation</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Type de consultation:</span>
                            <span id="summary-type" class="font-medium"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Créneau:</span>
                            <span id="summary-slot" class="font-medium"></span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t border-blue-300 pt-2 mt-2">
                            <span>Total:</span>
                            <span id="summary-price" class="text-blue-600"></span>
                        </div>
                    </div>
                </div>

                <!-- Bouton de paiement -->
                <button type="submit" id="pay-button" disabled
                        class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 px-6 rounded-lg font-semibold text-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        Payer et réserver maintenant
                    </span>
                </button>
            </form>
        </div>

        <!-- Information supplémentaire -->
        <div class="mt-12 bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-center mb-6">❓ Comment ça marche ?</h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">💳</span>
                    </div>
                    <h4 class="font-semibold mb-2">1. Payez en ligne</h4>
                    <p class="text-gray-600">Paiement sécurisé avec Stripe pour réserver votre créneau</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h4 class="font-semibold mb-2">2. Recevez le lien WhatsApp</h4>
                    <p class="text-gray-600">Un lien WhatsApp personnalisé pour nous contacter directement</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">🎯</span>
                    </div>
                    <h4 class="font-semibold mb-2">3. Consultation vidéo</h4>
                    <p class="text-gray-600">Appel vidéo à l'heure convenue pour discuter de votre projet</p>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="mt-8 bg-gray-100 rounded-2xl p-8">
            <h3 class="text-xl font-bold mb-6">🤔 Questions fréquentes</h3>
            <div class="space-y-4">
                <details class="bg-white rounded-lg p-4">
                    <summary class="font-semibold cursor-pointer">Que se passe-t-il après le paiement ?</summary>
                    <p class="mt-2 text-gray-600">Vous recevrez immédiatement un lien WhatsApp personnalisé pour me contacter et confirmer le rendez-vous.</p>
                </details>
                <details class="bg-white rounded-lg p-4">
                    <summary class="font-semibold cursor-pointer">Puis-je annuler ou reporter ?</summary>
                    <p class="mt-2 text-gray-600">Oui, contactez-moi au moins 24h avant le rendez-vous via WhatsApp pour reprogrammer.</p>
                </details>
                <details class="bg-white rounded-lg p-4">
                    <summary class="font-semibold cursor-pointer">Quels types de projets puis-je présenter ?</summary>
                    <p class="mt-2 text-gray-600">Applications mobiles, sites web, APIs, e-commerce, automatisation - tous projets de développement sont bienvenus !</p>
                </details>
            </div>
        </div>
    </div>

    <!-- Loader -->
    <div id="loader" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 flex items-center">
            <svg class="animate-spin h-5 w-5 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Traitement du paiement...
        </div>
    </div>

    <script>
        const stripe = Stripe('{{ config("services.stripe.key") }}');
        let selectedConsultationType = null;
        let selectedSlot = null;
        let selectedPrice = 0;

        const consultationData = {
            @foreach($consultationTypes as $type)
            '{{ $type['id'] }}': {
                name: '{{ $type['name'] }}',
                duration: '{{ $type['duration'] }}',
                price: {{ $type['price'] }}
            },
            @endforeach
        };

        function selectConsultation(type) {
            selectedConsultationType = type;
            selectedPrice = consultationData[type].price;
            
            // Mise à jour des étapes
            document.getElementById('step-2').classList.remove('bg-gray-300', 'text-gray-600');
            document.getElementById('step-2').classList.add('bg-blue-500', 'text-white');
            
            // Masquer les types et afficher le formulaire
            document.getElementById('consultation-types').classList.add('hidden');
            document.getElementById('reservation-form').classList.remove('hidden');
            document.getElementById('selected-consultation').value = type;
            
            // Scroll vers le formulaire
            document.getElementById('reservation-form').scrollIntoView({ behavior: 'smooth' });
        }

        function backToSelection() {
            document.getElementById('consultation-types').classList.remove('hidden');
            document.getElementById('reservation-form').classList.add('hidden');
            
            // Reset des étapes
            document.getElementById('step-2').classList.add('bg-gray-300', 'text-gray-600');
            document.getElementById('step-2').classList.remove('bg-blue-500', 'text-white');
        }

        function selectSlot(slotValue) {
            // Désélectionner tous les créneaux
            document.querySelectorAll('.slot-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            
            // Sélectionner le créneau cliqué
            event.target.classList.add('selected');
            selectedSlot = slotValue;
            document.getElementById('selected-slot').value = slotValue;
            
            // Mettre à jour le résumé
            updateSummary();
        }

        function updateSummary() {
            if (selectedConsultationType && selectedSlot) {
                const consultation = consultationData[selectedConsultationType];
                const slotDate = new Date(selectedSlot);
                const formattedDate = slotDate.toLocaleDateString('fr-FR', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                document.getElementById('summary-type').textContent = consultation.name;
                document.getElementById('summary-slot').textContent = formattedDate;
                document.getElementById('summary-price').textContent = (consultation.price / 100) + '€';
                document.getElementById('consultation-summary').classList.remove('hidden');
                
                // Activer le bouton de paiement
                document.getElementById('pay-button').disabled = false;
                
                // Mise à jour de l'étape 3
                document.getElementById('step-3').classList.remove('bg-gray-300', 'text-gray-600');
                document.getElementById('step-3').classList.add('bg-blue-500', 'text-white');
            }
        }

        // Validation du formulaire
        document.getElementById('consultation-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            // Validation basique
            if (!data.client_name || !data.client_email || !data.client_phone || !data.project_description || !selectedSlot) {
                alert('Veuillez remplir tous les champs requis');
                return;
            }
            
            // Afficher le loader
            document.getElementById('loader').classList.remove('hidden');
            
            try {
                const response = await fetch('{{ route("consultations.create-session") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
                });
                
                const session = await response.json();
                
                if (session.error) {
                    throw new Error(session.error);
                }
                
                // Redirection vers Stripe Checkout
                window.location.href = session.url;
                
            } catch (error) {
                document.getElementById('loader').classList.add('hidden');
                alert('Erreur: ' + error.message);
            }
        });

        // Validation du formulaire en temps réel
        document.getElementById('consultation-form').addEventListener('input', function() {
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            if (data.client_name && data.client_email && data.client_phone && data.project_description && selectedSlot) {
                updateSummary();
            }
        });
    </script>
</body>
</html>
