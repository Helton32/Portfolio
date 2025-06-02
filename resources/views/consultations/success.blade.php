<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Réservée - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .pulse-animation { animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    </style>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-2xl w-full text-center">
        <!-- Icône de succès -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <!-- Message de succès -->
        <h1 class="text-3xl font-bold text-gray-900 mb-4">🎉 Consultation Réservée !</h1>
        <p class="text-xl text-gray-600 mb-8">Votre paiement a été traité avec succès. Votre consultation est confirmée !</p>

        @if(isset($session) && $session)
            <!-- Détails de la consultation -->
            <div class="bg-blue-50 rounded-lg p-6 mb-8 text-left">
                <h3 class="font-semibold text-gray-900 mb-4">📋 Détails de votre consultation</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Type:</span>
                        <span class="font-medium">
                            @switch($session->metadata->consultation_type ?? 'standard')
                                @case('express')
                                    Consultation Express (15min)
                                    @break
                                @case('premium')
                                    Consultation Premium (60min)
                                    @break
                                @default
                                    Consultation Standard (30min)
                            @endswitch
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Client:</span>
                        <span class="font-medium">{{ $session->metadata->client_name ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Créneau:</span>
                        <span class="font-medium">{{ $session->metadata->selected_slot ?? 'À confirmer' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Montant:</span>
                        <span class="font-medium text-green-600">{{ number_format($amount, 2) }} {{ $currency }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID de paiement:</span>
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

        <!-- Instructions WhatsApp -->
        <div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-lg p-6 mb-8">
            <h3 class="font-semibold text-gray-900 mb-4">📱 Prochaine étape</h3>
            <p class="text-gray-700 mb-6">Cliquez sur le bouton ci-dessous pour m'envoyer un message WhatsApp avec vos détails de réservation. Je vous confirmerai rapidement le rendez-vous !</p>
            
            @if(isset($whatsappLink))
            <a href="{{ $whatsappLink }}" target="_blank" rel="noopener"
               class="pulse-animation inline-flex items-center bg-green-500 text-white px-8 py-4 rounded-lg font-semibold hover:bg-green-600 transition-all text-lg shadow-lg">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                Contacter Halick sur WhatsApp
            </a>
            @endif
        </div>

        <!-- Étapes suivantes -->
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
            <h3 class="font-semibold text-gray-900 mb-4">⏭️ Que se passe-t-il maintenant ?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">1️⃣</span>
                    </div>
                    <h4 class="font-medium mb-1">Contact WhatsApp</h4>
                    <p class="text-gray-600">Envoyez-moi le message via WhatsApp</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">2️⃣</span>
                    </div>
                    <h4 class="font-medium mb-1">Confirmation</h4>
                    <p class="text-gray-600">Je confirme le créneau sous 2h</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl">3️⃣</span>
                    </div>
                    <h4 class="font-medium mb-1">Consultation</h4>
                    <p class="text-gray-600">Appel vidéo WhatsApp à l'heure</p>
                </div>
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
            <h4 class="font-semibold text-yellow-800 mb-2">📌 Informations importantes</h4>
            <ul class="text-yellow-700 text-sm text-left space-y-1">
                <li>• Vérifiez que votre numéro WhatsApp est correct</li>
                <li>• Préparez vos questions à l'avance pour optimiser le temps</li>
                <li>• L'appel se fera via WhatsApp (pas besoin d'autre app)</li>
                <li>• Pour annuler/reporter : me contacter 24h avant minimum</li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" 
               class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 transition-all">
                Retour à l'accueil
            </a>
            <a href="{{ route('consultations.index') }}" 
               class="bg-blue-100 text-blue-700 px-6 py-3 rounded-lg font-medium hover:bg-blue-200 transition-all">
                Réserver une autre consultation
            </a>
        </div>

        <!-- Information de contact -->
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>Un problème ? Contactez-moi directement :</p>
            <p class="mt-1">
                📧 <a href="mailto:halick@yalink.fr" class="text-blue-600 hover:underline">halick@yalink.fr</a>
            </p>
        </div>
    </div>
</body>
</html>
