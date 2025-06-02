<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- En-tête -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">📞 Gestion des Consultations</h1>
                            <p class="text-gray-600 mt-1">Gérez vos consultations vidéo WhatsApp</p>
                        </div>
                        <div class="flex space-x-4">
                            <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-lg">
                                <div class="text-lg font-bold">{{ $upcomingCount }}</div>
                                <div class="text-xs">À venir</div>
                            </div>
                            <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg">
                                <div class="text-lg font-bold">{{ $todayCount }}</div>
                                <div class="text-xs">Aujourd'hui</div>
                            </div>
                            <div class="bg-purple-100 text-purple-800 px-4 py-2 rounded-lg">
                                <div class="text-lg font-bold">{{ number_format($totalRevenue / 100, 0) }}€</div>
                                <div class="text-xs">Revenus</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des consultations -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-lg font-semibold mb-4">Consultations récentes</h2>
                    
                    @if($consultations->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($consultations as $consultation)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $consultation->client_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $consultation->client_email }}</div>
                                                <div class="text-sm text-gray-500">📱 {{ $consultation->client_phone }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $consultation->consultation_type_name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $consultation->scheduled_at_formatted }}</div>
                                            @if($consultation->scheduled_at->isToday())
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Aujourd'hui</span>
                                            @elseif($consultation->scheduled_at->isFuture())
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">À venir</span>
                                            @elseif($consultation->isExpired())
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Expiré</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $consultation->formatted_amount }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                @if($consultation->status === 'completed') bg-green-100 text-green-800
                                                @elseif($consultation->status === 'paid') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ $consultation->status_label }}
                                            </span>
                                            @if($consultation->whatsapp_contacted)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-1">Contacté</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <!-- Bouton WhatsApp -->
                                            <a href="{{ $consultation->whatsapp_link }}" target="_blank" 
                                               class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-all">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                                </svg>
                                                WhatsApp
                                            </a>

                                            <!-- Marquer comme contacté -->
                                            @if(!$consultation->whatsapp_contacted)
                                            <form method="POST" action="{{ route('admin.consultations.contact', $consultation) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-all">
                                                    ✓ Contacté
                                                </button>
                                            </form>
                                            @endif

                                            <!-- Marquer comme terminé -->
                                            @if($consultation->canBeCompleted())
                                            <form method="POST" action="{{ route('admin.consultations.complete', $consultation) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-all">
                                                    ✓ Terminé
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                    
                                    <!-- Détails du projet (collapsible) -->
                                    <tr class="bg-gray-50">
                                        <td colspan="6" class="px-6 py-3">
                                            <details class="group">
                                                <summary class="cursor-pointer text-sm font-medium text-gray-700 hover:text-gray-900">
                                                    📋 Description du projet
                                                </summary>
                                                <div class="mt-2 text-sm text-gray-600 bg-white p-3 rounded border">
                                                    {{ $consultation->project_description }}
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $consultations->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-6xl mb-4">📞</div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune consultation</h3>
                            <p class="text-gray-500 mb-4">Les consultations réservées apparaîtront ici</p>
                            <a href="{{ route('consultations.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
                                Voir la page de réservation
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.fixed.bottom-4').remove();
            }, 3000);
        </script>
    @endif
</x-app-layout>
