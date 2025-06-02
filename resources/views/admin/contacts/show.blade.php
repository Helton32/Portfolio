">👤 Informations Contact</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nom</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contact->name }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a href="mailto:{{ $contact->email }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $contact->email }}
                                    </a>
                                </dd>
                            </div>
                            
                            @if($contact->phone)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <a href="tel:{{ $contact->phone }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $contact->phone }}
                                    </a>
                                </dd>
                            </div>
                            @endif
                            
                            @if($contact->company)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Entreprise</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contact->company }}</dd>
                            </div>
                            @endif
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Sujet</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $contact->subject }}</dd>
                            </div>
                        </div>
                    </div>

                    <!-- Métadonnées -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">📊 Métadonnées</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Date de réception</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contact->formatted_created_at }}</dd>
                            </div>
                            
                            @if($contact->read_at)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Lu le</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contact->read_at->format('d/m/Y à H:i') }}</dd>
                            </div>
                            @endif
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Adresse IP</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $contact->ip_address ?? 'N/A' }}</dd>
                            </div>
                            
                            @if($contact->user_agent)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Navigateur</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-words">{{ Str::limit($contact->user_agent, 100) }}</dd>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">⚡ Actions Rapides</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}&body=Bonjour {{ $contact->name }},%0D%0A%0D%0AMerci pour votre message concernant '{{ $contact->subject }}'." 
                               class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                📧 Répondre par email
                            </a>
                            
                            @if($contact->phone)
                            <a href="tel:{{ $contact->phone }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                📞 Appeler
                            </a>
                            @endif
                            
                            <button onclick="copyContactInfo()" 
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                📋 Copier les infos
                            </button>
                            
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?')"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Projet suggéré -->
                    @if(str_contains(strtolower($contact->subject), 'mobile') || str_contains(strtolower($contact->message), 'mobile'))
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600">📱</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Projet Mobile Détecté</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <p>Ce contact semble intéressé par une application mobile. Vous pourriez partager :</p>
                                    <ul class="mt-1 list-disc list-inside">
                                        <li><a href="{{ route('mobile-apps') }}" class="underline">Vos apps mobiles</a></li>
                                        <li>Portfolio CleanConnect & ChatApp</li>
                                        <li>Expertise React Native</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @elseif(str_contains(strtolower($contact->subject), 'laravel') || str_contains(strtolower($contact->message), 'laravel'))
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                    <span class="text-red-600">🌐</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Projet Laravel Détecté</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <p>Ce contact s'intéresse au développement Laravel. Mettez en avant :</p>
                                    <ul class="mt-1 list-disc list-inside">
                                        <li>APIs CleanConnect & Sport</li>
                                        <li>Portfolio Laravel actuel</li>
                                        <li>Expertise PHP & MySQL</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyContactInfo() {
            const contactInfo = `
Nom: {{ $contact->name }}
Email: {{ $contact->email }}
@if($contact->phone)Téléphone: {{ $contact->phone }}@endif
@if($contact->company)Entreprise: {{ $contact->company }}@endif
Sujet: {{ $contact->subject }}
Date: {{ $contact->formatted_created_at }}

Message:
{{ $contact->message }}
            `.trim();
            
            navigator.clipboard.writeText(contactInfo).then(function() {
                alert('Informations copiées dans le presse-papiers !');
            }, function(err) {
                console.error('Erreur lors de la copie : ', err);
            });
        }
    </script>
</x-app-layout>
