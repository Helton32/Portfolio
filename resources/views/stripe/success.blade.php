<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Réussi - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center">
        <!-- Icône de succès -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <!-- Message de succès -->
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Paiement Réussi !</h1>
        <p class="text-gray-600 mb-6">Votre paiement a été traité avec succès.</p>

        @if(isset($session) && $session)
            <!-- Détails du paiement -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold text-gray-900 mb-3">Détails du paiement</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Montant:</span>
                        <span class="font-medium">{{ number_format($amount, 2) }} {{ $currency }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Statut:</span>
                        <span class="text-green-600 font-medium">Payé</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID de session:</span>
                        <span class="font-mono text-xs">{{ substr($session->id, 0, 20) }}...</span>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($error))
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-800 text-sm">{{ $error }}</p>
            </div>
        @endif

        <!-- Actions -->
        <div class="space-y-3">
            <a href="{{ route('home') }}" class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                Retour à l'accueil
            </a>
            <a href="{{ route('contact') }}" class="block w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                Nous contacter
            </a>
        </div>

        <!-- Information -->
        <div class="mt-6 text-xs text-gray-500">
            <p>Un email de confirmation sera envoyé sous peu.</p>
            <p class="mt-1">Pour toute question, n'hésitez pas à nous contacter.</p>
        </div>
    </div>
</body>
</html>
