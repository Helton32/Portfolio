<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Sécurisé - {{ config('app.name') }}</title>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Paiement Sécurisé</h1>
            <p class="text-gray-600 mt-2">Choisissez votre méthode de paiement</p>
        </div>

        <!-- Sélection du service -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Service</label>
            <select id="service-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="consultation" data-price="5000">Consultation (50€)</option>
                <option value="website" data-price="150000">Site Web (1,500€)</option>
                <option value="mobile_app" data-price="300000">Application Mobile (3,000€)</option>
                <option value="custom" data-price="custom">Montant personnalisé</option>
            </select>
        </div>

        <!-- Montant personnalisé -->
        <div id="custom-amount" class="mb-6 hidden">
            <label class="block text-sm font-medium text-gray-700 mb-2">Montant (en centimes)</label>
            <input type="number" id="custom-price" min="50" placeholder="5000" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">Exemple: 5000 = 50.00€</p>
        </div>

        <!-- Email -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" id="customer-email" placeholder="votre@email.com" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
        </div>

        <!-- Boutons de paiement -->
        <div class="space-y-4">
            <!-- Stripe Checkout -->
            <button id="checkout-button" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13.479 9.883c-1.626-.604-2.512-1.067-2.512-1.803 0-.622.511-.977 1.317-.977 1.423 0 2.83.674 2.83.674l.547-1.692s-1.257-.811-3.285-.811c-1.843 0-3.117 1.084-3.117 2.639 0 1.312 1.089 2.151 2.761 2.811 1.405.543 2.318 1.028 2.318 1.837 0 .758-.553 1.112-1.435 1.112-1.504 0-3.196-.94-3.196-.94l-.584 1.765s1.671 1.022 3.682 1.022c1.978 0 3.241-1.022 3.241-2.747 0-1.321-1.089-2.179-2.767-2.89z"/>
                </svg>
                Payer avec Stripe Checkout
            </button>

            <!-- Paiement intégré -->
            <button id="custom-payment-button" class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-green-700 transition-colors">
                Paiement Intégré
            </button>
        </div>

        <!-- Formulaire de paiement intégré -->
        <div id="custom-payment-form" class="mt-6 hidden">
            <div class="border border-gray-300 rounded-lg p-4 mb-4">
                <div id="card-element" class="p-2">
                    <!-- Stripe Elements will create form elements here -->
                </div>
                <div id="card-errors" role="alert" class="text-red-600 text-sm mt-2"></div>
            </div>
            <button id="submit-payment" class="w-full bg-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-purple-700 transition-colors">
                Confirmer le Paiement
            </button>
        </div>

        <!-- Loader -->
        <div id="loader" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 flex items-center">
                <svg class="animate-spin h-5 w-5 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Traitement en cours...
            </div>
        </div>

        <!-- Informations de sécurité -->
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-500">
                🔒 Paiement sécurisé par Stripe<br>
                Vos données bancaires sont cryptées et sécurisées
            </p>
        </div>
    </div>

    <script>
        // Configuration Stripe
        const stripe = Stripe('{{ config("services.stripe.key") }}');
        let elements, cardElement, currentPaymentIntent;

        // Éléments DOM
        const serviceSelect = document.getElementById('service-select');
        const customAmountDiv = document.getElementById('custom-amount');
        const customPriceInput = document.getElementById('custom-price');
        const customerEmailInput = document.getElementById('customer-email');
        const checkoutButton = document.getElementById('checkout-button');
        const customPaymentButton = document.getElementById('custom-payment-button');
        const customPaymentForm = document.getElementById('custom-payment-form');
        const submitPaymentButton = document.getElementById('submit-payment');
        const loader = document.getElementById('loader');

        // Gestion du service sélectionné
        serviceSelect.addEventListener('change', function() {
            if (this.value === 'custom') {
                customAmountDiv.classList.remove('hidden');
            } else {
                customAmountDiv.classList.add('hidden');
            }
        });

        // Stripe Checkout
        checkoutButton.addEventListener('click', async function() {
            const email = customerEmailInput.value;
            if (!email) {
                alert('Veuillez saisir votre email');
                return;
            }

            const selectedOption = serviceSelect.selectedOptions[0];
            let amount = selectedOption.dataset.price;
            
            if (amount === 'custom') {
                amount = customPriceInput.value;
                if (!amount || amount < 50) {
                    alert('Veuillez saisir un montant valide (minimum 50 centimes)');
                    return;
                }
            }

            showLoader(true);

            try {
                const response = await fetch('{{ route("stripe.create-checkout-session") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        amount: parseInt(amount),
                        email: email,
                        product_name: selectedOption.text,
                        service_type: serviceSelect.value
                    })
                });

                const session = await response.json();
                
                if (session.error) {
                    throw new Error(session.error);
                }

                // Redirection vers Stripe Checkout
                window.location.href = session.url;
            } catch (error) {
                showLoader(false);
                alert('Erreur: ' + error.message);
            }
        });

        // Paiement intégré
        customPaymentButton.addEventListener('click', function() {
            if (customPaymentForm.classList.contains('hidden')) {
                initializeStripeElements();
                customPaymentForm.classList.remove('hidden');
                this.textContent = 'Masquer le formulaire';
            } else {
                customPaymentForm.classList.add('hidden');
                this.textContent = 'Paiement Intégré';
            }
        });

        // Initialiser Stripe Elements
        function initializeStripeElements() {
            if (elements) return;

            elements = stripe.elements();
            cardElement = elements.create('card', {
                style: {
                    base: {
                        fontSize: '16px',
                        color: '#424770',
                        '::placeholder': {
                            color: '#aab7c4',
                        },
                    },
                },
            });

            cardElement.mount('#card-element');

            cardElement.on('change', ({error}) => {
                const displayError = document.getElementById('card-errors');
                if (error) {
                    displayError.textContent = error.message;
                } else {
                    displayError.textContent = '';
                }
            });
        }

        // Soumettre le paiement intégré
        submitPaymentButton.addEventListener('click', async function() {
            const email = customerEmailInput.value;
            if (!email) {
                alert('Veuillez saisir votre email');
                return;
            }

            const selectedOption = serviceSelect.selectedOptions[0];
            let amount = selectedOption.dataset.price;
            
            if (amount === 'custom') {
                amount = customPriceInput.value;
                if (!amount || amount < 50) {
                    alert('Veuillez saisir un montant valide (minimum 50 centimes)');
                    return;
                }
            }

            showLoader(true);

            try {
                // Créer PaymentIntent
                const response = await fetch('{{ route("stripe.create-payment-intent") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        amount: parseInt(amount),
                        service_type: serviceSelect.value
                    })
                });

                const { client_secret, error } = await response.json();
                
                if (error) {
                    throw new Error(error);
                }

                // Confirmer le paiement
                const { error: confirmError, paymentIntent } = await stripe.confirmCardPayment(client_secret, {
                    payment_method: {
                        card: cardElement,
                        billing_details: {
                            email: email
                        }
                    }
                });

                showLoader(false);

                if (confirmError) {
                    document.getElementById('card-errors').textContent = confirmError.message;
                } else {
                    // Paiement réussi
                    window.location.href = '{{ route("stripe.success") }}?payment_intent=' + paymentIntent.id;
                }
            } catch (error) {
                showLoader(false);
                alert('Erreur: ' + error.message);
            }
        });

        // Afficher/masquer le loader
        function showLoader(show) {
            if (show) {
                loader.classList.remove('hidden');
            } else {
                loader.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
