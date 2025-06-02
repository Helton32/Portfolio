<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Annulée - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-yellow-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center">
        <!-- Icône d'annulation -->
        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
        </div>

        <!-- Message d'annulation -->
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Consultation Annulée</h1>
        <p class="text-gray-600 mb-8">Votre réservation de consultation a été annulée. Aucun montant n'a été débité.</p>

        <!-- Raisons possibles -->
        <div class="bg-blue-50 rounded-lg p-4 mb-6 text-left">
            <h3 class="font-semibold text-gray-900 mb-3">🤔 Pourquoi réserver une consultation ?</h3>
            <ul class="text-sm text-gray-700 space-y-2">
                <li>• <strong>Gain de temps</strong> : Évitez les allers-retours d'emails</li>
                <li>• <strong>Conseils personnalisés</strong> : Solutions adaptées à votre projet</li>
                <li>• <strong>Devis précis</strong> : Estimation fiable après analyse</li>
                <li>• <strong>Expertise technique</strong> : 5+ ans d'expérience</li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="space-y-3">
            <a href="{{ route('consultations.index') }}" 
               class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-all">
                Réessayer la réservation
            </a>
            <a href="{{ route('contact') }}" 
               class="block w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-all">
                Contact gratuit
            </a>
            <a href="{{ route('home') }}" 
               class="block w-full text-gray-500 py-2 hover:text-gray-700 transition-all">
                Retour à l'accueil
            </a>
        </div>

        <!-- Information -->
        <div class="mt-6 text-xs text-gray-500">
            <p>Des questions ? Contactez-moi directement :</p>
            <p class="mt-1">📧 halick@yalink.fr</p>
        </div>
    </div>
</body>
</html>
