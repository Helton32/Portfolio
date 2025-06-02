<x-app-layout>
    <!-- Styles pour les animations -->
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8); }
        }
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .floating { animation: float 6s ease-in-out infinite; }
        .pulse-glow { animation: pulse-glow 3s ease-in-out infinite; }
        .gradient-animate { 
            background-size: 200% 200%;
            animation: gradient-shift 8s ease infinite;
        }
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(139, 69, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
        }
    </style>

    <!-- Hero Section - Focus Consultation -->
    <section class="relative min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 gradient-animate overflow-hidden" 
             style="background-image: 
                url('https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80'),
                linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 58, 138, 0.9), rgba(67, 56, 202, 0.95));">
        
        <!-- Particules flottantes -->
        <div class="absolute inset-0">
            <!-- Cercles flottants -->
            <div class="absolute top-20 left-10 w-4 h-4 bg-blue-400/30 rounded-full floating" style="animation-delay: 0s;"></div>
            <div class="absolute top-40 right-20 w-6 h-6 bg-purple-400/20 rounded-full floating" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-40 left-20 w-3 h-3 bg-green-400/40 rounded-full floating" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 right-10 w-5 h-5 bg-cyan-400/25 rounded-full floating" style="animation-delay: 3s;"></div>
            
            <!-- Lignes de connexion animées -->
            <svg class="absolute inset-0 w-full h-full opacity-20" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="line-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:0.6" />
                        <stop offset="100%" style="stop-color:#8B5CF6;stop-opacity:0.2" />
                    </linearGradient>
                </defs>
                <path d="M50 50 Q200 100 400 80 T800 120" stroke="url(#line-gradient)" stroke-width="2" fill="none" class="floating"/>
                <path d="M100 200 Q300 150 500 180 T900 160" stroke="url(#line-gradient)" stroke-width="1.5" fill="none" class="floating" style="animation-delay: 1s;"/>
            </svg>
        </div>

        <!-- Grid pattern overlay -->
        <div class="absolute inset-0 bg-pattern opacity-30"></div>
        
        <!-- Main content overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent"></div>
        <!-- Contenu principal -->
        <div class="relative z-10 flex items-center justify-center min-h-screen p-8 md:p-12">
        <div class="max-w-6xl mx-auto text-center">
            <div class="mb-8">
                <span class="inline-flex items-center px-6 py-3 rounded-full text-sm font-medium bg-gradient-to-r from-green-400/20 to-emerald-400/20 text-green-300 mb-6 border border-green-400/30 pulse-glow">
                    📞 Hotline Technique Développeur • Consultation Vidéo WhatsApp Disponible
                </span>
            </div>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 leading-tight">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-400">Hotline Technique</span>
                <br>Développeur <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Full Stack</span>
                <br><span class="text-lg md:text-2xl font-normal text-gray-300">Spécialisé 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-400">Mobile & Web</span> • 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">IA</span></span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 mb-12 max-w-4xl mx-auto leading-relaxed">
                🆘 <strong class="text-white">Problème technique ? Projet bloqué ? Besoin d'intégrer l'IA ?</strong><br>
                <strong class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-400">Appelez la hotline technique Yalink</strong> • Consultation vidéo WhatsApp immédiate<br>
                <span class="text-gray-300">Conseils, déblocage, intégration IA, devis et solutions concrètes en direct.</span>
            </p>
            
            <!-- CTA Principal -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                <a href="{{ route('consultations.index') }}" 
                   class="inline-flex items-center bg-gradient-to-r from-green-500 to-emerald-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 shadow-lg">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    Réserver une consultation
                </a>
                <a href="{{ route('portfolio') }}" 
                   class="inline-flex items-center bg-white text-gray-700 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-gray-50 transition-all duration-200 shadow-lg border">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Voir mes réalisations
                </a>
            </div>

            <!-- Stats rapides -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16">
                <div class="text-center group">
                    <div class="relative">
                        <div class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400 mb-2 group-hover:scale-110 transition-transform duration-300">5+</div>
                        <div class="absolute inset-0 bg-blue-400/20 rounded-full blur-xl group-hover:bg-blue-400/40 transition-all duration-300"></div>
                    </div>
                    <div class="text-sm text-gray-300 font-medium">Années d'expérience</div>
                </div>
                <div class="text-center group">
                    <div class="relative">
                        <div class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-400 mb-2 group-hover:scale-110 transition-transform duration-300">3</div>
                        <div class="absolute inset-0 bg-green-400/20 rounded-full blur-xl group-hover:bg-green-400/40 transition-all duration-300"></div>
                    </div>
                    <div class="text-sm text-gray-300 font-medium">Apps mobiles créées</div>
                </div>
                <div class="text-center group">
                    <div class="relative">
                        <div class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400 mb-2 group-hover:scale-110 transition-transform duration-300">15+</div>
                        <div class="absolute inset-0 bg-purple-400/20 rounded-full blur-xl group-hover:bg-purple-400/40 transition-all duration-300"></div>
                    </div>
                    <div class="text-sm text-gray-300 font-medium">Projets IA intégrés</div>
                </div>
                <div class="text-center group">
                    <div class="relative">
                        <div class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-400 mb-2 group-hover:scale-110 transition-transform duration-300">24/7</div>
                        <div class="absolute inset-0 bg-orange-400/20 rounded-full blur-xl group-hover:bg-orange-400/40 transition-all duration-300"></div>
                    </div>
                    <div class="text-sm text-gray-300 font-medium">Hotline disponible</div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Types de Consultation - Version Compacte -->
    <section class="relative bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 rounded-3xl shadow-2xl mb-8 p-12 overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 left-0 w-full h-full bg-pattern"></div>
        </div>
        
        <!-- Floating elements -->
        <div class="absolute top-10 right-10 w-20 h-20 bg-blue-200/30 rounded-full floating" style="animation-delay: 0.5s;"></div>
        <div class="absolute bottom-10 left-10 w-16 h-16 bg-purple-200/30 rounded-full floating" style="animation-delay: 1.5s;"></div>
        
        <div class="relative z-10 max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">📞 Hotline Technique • Consultations Disponibles</h2>
                <p class="text-xl text-gray-600 mb-4">Service d'assistance technique immédiate par vidéo WhatsApp</p>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 max-w-4xl mx-auto">
                    <div class="flex items-center justify-center mb-2">
                        <span class="text-green-600 font-semibold">🆘 URGENCE TECHNIQUE ? APPELEZ LA HOTLINE !</span>
                    </div>
                    <p class="text-sm text-green-700">
                        ✅ Problème de code à résoudre • ✅ Application qui plante • ✅ Serveur inaccessible<br>
                        ✅ Bug critique • ✅ Déploiement qui échoue • ✅ Intégration IA • ✅ Besoin d'aide immédiate
                    </p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- SOS Express -->
                <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-2xl p-6 border border-red-200 hover:shadow-lg transition-all">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">🆘</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">SOS Express</h3>
                        <div class="text-3xl font-bold text-red-600 mb-3">35€</div>
                        <p class="text-gray-600 text-sm mb-4">20 min • Hotline technique urgente</p>
                        <ul class="text-xs text-gray-600 space-y-1">
                            <li>🚨 Déblocage immédiat</li>
                            <li>⚡ Solution express</li>
                            <li>📱 WhatsApp instantané</li>
                            <li>🎯 Réparation rapide</li>
                        </ul>
                    </div>
                </div>

                <!-- Consultation IA (Nouveau) -->
                <div class="bg-gradient-to-br from-cyan-50 to-blue-50 rounded-2xl p-6 border-2 border-cyan-300 hover:shadow-lg transition-all relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                        <span class="bg-cyan-500 text-white px-4 py-1 rounded-full text-sm font-semibold">🤖 NOUVEAU</span>
                    </div>
                    <div class="text-center pt-3">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">🤖</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Intégration IA</h3>
                        <div class="text-3xl font-bold text-cyan-600 mb-3">75€</div>
                        <p class="text-gray-600 text-sm mb-4">45 min • Conseil & Implémentation IA</p>
                        <ul class="text-xs text-gray-600 space-y-1">
                            <li>🧠 Stratégie IA personnalisée</li>
                            <li>🔧 Intégration API ChatGPT/Claude</li>
                            <li>⚡ Tests et optimisation</li>
                            <li>📋 Documentation complète</li>
                        </ul>
                    </div>
                </div>

                <!-- Pro Standard -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200 hover:shadow-lg transition-all">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">💼</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Pro Standard</h3>
                        <div class="text-3xl font-bold text-blue-600 mb-3">60€</div>
                        <p class="text-gray-600 text-sm mb-4">40 min • Support technique avancé</p>
                        <ul class="text-xs text-gray-600 space-y-1">
                            <li>🔧 Diagnostic approfondi</li>
                            <li>📹 Session vidéo détaillée</li>
                            <li>📋 Plan d'action précis</li>
                            <li>💰 Devis gratuit inclus</li>
                        </ul>
                    </div>
                </div>

                <!-- Expert Premium -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-purple-300 hover:shadow-lg transition-all relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                        <span class="bg-purple-500 text-white px-4 py-1 rounded-full text-sm font-semibold">⭐ PREMIUM</span>
                    </div>
                    <div class="text-center pt-3">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">🚀</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Expert Premium</h3>
                        <div class="text-3xl font-bold text-purple-600 mb-3">120€</div>
                        <p class="text-gray-600 text-sm mb-4">90 min • Expertise complète + Suivi</p>
                        <ul class="text-xs text-gray-600 space-y-1">
                            <li>🔍 Audit complet + Architecture</li>
                            <li>📚 Formation & Mentoring</li>
                            <li>🛡️ Support 15 jours inclus</li>
                            <li>📄 Rapport détaillé + Roadmap</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('consultations.index') }}" 
                   class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all">
                    Voir tous les détails et réserver
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Section Hotline Technique -->
    <section class="relative bg-gradient-to-br from-red-900 via-orange-900 to-yellow-900 rounded-3xl shadow-2xl mb-8 p-12 overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-gradient-to-r from-red-500/20 to-orange-500/20"></div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-400/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-red-400/10 rounded-full blur-2xl"></div>
        </div>
        
        <!-- Floating warning icons -->
        <div class="absolute top-8 right-8 text-6xl opacity-20 floating">🚨</div>
        <div class="absolute bottom-8 left-8 text-4xl opacity-20 floating" style="animation-delay: 1s;">⚡</div>
        
        <div class="relative z-10 max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                    🆘 Comment fonctionne la 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400">Hotline Technique</span> ?
                </h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group text-center p-8 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                    <div class="w-20 h-20 bg-gradient-to-r from-red-400 to-orange-400 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 pulse-glow">
                        <span class="text-3xl text-white">1️⃣</span>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-white">🚨 Problème Urgent ?</h3>
                    <p class="text-gray-200 text-sm leading-relaxed">
                        Bug critique, serveur planté, application qui ne fonctionne plus ? 
                        Code qui ne compile pas ? Déploiement qui échoue ?
                    </p>
                </div>
                
                <div class="group text-center p-8 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                    <div class="w-20 h-20 bg-gradient-to-r from-green-400 to-emerald-400 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 pulse-glow">
                        <span class="text-3xl text-white">2️⃣</span>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-white">📞 Appelez la Hotline</h3>
                    <p class="text-gray-200 text-sm leading-relaxed">
                        Réservez votre consultation express ou contactez directement via WhatsApp. 
                        Réponse garantie en moins de 5 minutes !
                    </p>
                </div>
                
                <div class="group text-center p-8 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-400 to-cyan-400 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 pulse-glow">
                        <span class="text-3xl text-white">3️⃣</span>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-white">⚡ Solution Immédiate</h3>
                    <p class="text-gray-200 text-sm leading-relaxed">
                        Session vidéo WhatsApp, partage d'écran, debug en direct. 
                        Diagnostic express, session de débuggage en direct via WhatsApp. 
                        Votre problème résolu en 15-60 minutes maximum !
                    </p>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 mt-8 border border-white/20">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-white">🎯 Exemples de problèmes résolus en urgence :</h3>
                </div>
                <div class="grid md:grid-cols-2 gap-6 text-sm text-gray-200">
                    <div class="bg-white/5 rounded-xl p-6 border border-white/10">
                        <strong class="text-red-400 text-lg">🚨 Urgences techniques :</strong>
                        <ul class="list-disc list-inside mt-3 space-y-2 leading-relaxed">
                            <li>Application React qui plante en production</li>
                            <li>Base de données inaccessible</li>
                            <li>Erreur 500 sur site Laravel</li>
                            <li>API qui ne répond plus</li>
                            <li>Serveur qui ne démarre pas</li>
                            <li>Crash application mobile</li>
                        </ul>
                    </div>
                    <div class="bg-white/5 rounded-xl p-6 border border-white/10">
                        <strong class="text-blue-400 text-lg">🔧 Déblocages développement :</strong>
                        <ul class="list-disc list-inside mt-3 space-y-2 leading-relaxed">
                            <li>Code qui ne compile pas</li>
                            <li>Problème de déploiement</li>
                            <li>Configuration serveur</li>
                            <li>Bug difficile à identifier</li>
                            <li>Intégration IA bloquée</li>
                            <li>Performance application</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Réalisations avec Images -->
    <section class="bg-white rounded-xl shadow-sm mb-8 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">🚀 Mes Réalisations</h2>
                <p class="text-xl text-gray-600">Applications mobiles et projets web</p>
            </div>

            <!-- Applications Mobiles -->
            <div class="mb-12">
                <h3 class="text-2xl font-semibold text-gray-900 mb-6 text-center">📱 Applications Mobiles</h3>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- CleanConnect - VRAIE CAPTURE -->
                    <div class="group bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/projects/mobile/cleanconnect-real.png') }}" 
                                 alt="CleanConnect App - Écran de démarrage réel" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <div class="absolute top-4 left-4">
                                <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🧚‍♀️ App Réelle</span>
                            </div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-semibold">✨ Magique</span>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">CleanConnect</h4>
                        <p class="text-gray-600 text-sm mb-4">Application de ménage avec thème magique • <strong>Le ménage comme par magie</strong></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">React Native</span>
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Laravel API</span>
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Stripe</span>
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Thème Magique ✨</span>
                        </div>
                        <a href="{{ route('mobile-apps') }}" class="text-purple-600 font-semibold hover:text-purple-800 transition-colors">
                            Voir l'application magique →
                        </a>
                    </div>

                    <!-- SportApp -->
                    <div class="group bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/projects/mobile/sportapp.svg') }}" 
                                 alt="SportApp" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <div class="absolute top-4 left-4">
                                <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🏃‍♂️ Fitness</span>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">SportApp</h4>
                        <p class="text-gray-600 text-sm mb-4">Gestion sportive et suivi fitness</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">React Native</span>
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">TypeScript</span>
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Laravel API</span>
                        </div>
                        <a href="{{ route('mobile-apps') }}" class="text-green-600 font-semibold hover:text-green-800 transition-colors">
                            Voir les détails →
                        </a>
                    </div>

                    <!-- ChatApp - VRAIES CAPTURES -->
                    <div class="group bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <!-- Composite de vraies captures -->
                            <div class="flex space-x-1 h-48">
                                <img src="{{ asset('images/projects/mobile/chatapp-login.png') }}" 
                                     alt="ChatApp Login" 
                                     class="w-1/4 h-full object-cover rounded-l opacity-80 group-hover:opacity-100 transition-opacity duration-300">
                                <img src="{{ asset('images/projects/mobile/chatapp-profile.png') }}" 
                                     alt="ChatApp Profile" 
                                     class="w-1/4 h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-300">
                                <img src="{{ asset('images/projects/mobile/chatapp-friends.png') }}" 
                                     alt="ChatApp Friends" 
                                     class="w-1/2 h-full object-cover rounded-r group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="absolute top-4 left-4">
                                <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">📱 App Réelle</span>
                            </div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-semibold">✅ Live</span>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">ChatApp + Games</h4>
                        <p class="text-gray-600 text-sm mb-4">Application de messagerie sociale avec système d'amis et mini-jeux intégrés • <strong>Application réelle et fonctionnelle</strong></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">React Native</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Socket.io</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Node.js</span>
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Fonctionnelle ✅</span>
                        </div>
                        <a href="{{ route('mobile-apps') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition-colors">
                            Voir les détails →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Projets Web -->
            <div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-6 text-center">🌐 Projets Web</h3>
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Portfolio avec Stripe -->
                    <div class="group bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/projects/web/portfolio-stripe.svg') }}" 
                                 alt="Portfolio avec Stripe" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <div class="absolute top-4 left-4">
                                <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">💳 E-commerce</span>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Portfolio + Système Stripe</h4>
                        <p class="text-gray-600 text-sm mb-4">Portfolio avec paiements intégrés et consultations WhatsApp</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Laravel</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Stripe</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">WhatsApp API</span>
                        </div>
                        <a href="{{ route('portfolio') }}" class="text-blue-600 font-semibold hover:text-blue-800 transition-colors">
                            Voir les détails →
                        </a>
                    </div>

                    <!-- Autres projets -->
                    <div class="group bg-gradient-to-br from-gray-50 to-slate-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/projects/web/web-projects.png') }}" 
                                 alt="Autres projets" 
                                 class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <div class="absolute top-4 left-4">
                                <span class="bg-gray-600 text-white px-3 py-1 rounded-full text-sm font-semibold">🛠️ Divers</span>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Autres Réalisations</h4>
                        <p class="text-gray-600 text-sm mb-4">Sites web, APIs, systèmes de gestion et plus encore</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">PHP</span>
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">JavaScript</span>
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">MySQL</span>
                        </div>
                        <a href="{{ route('portfolio') }}" class="text-gray-600 font-semibold hover:text-gray-800 transition-colors">
                            Découvrir →
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('portfolio') }}" 
                   class="inline-flex items-center bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition-all">
                    Voir toutes mes réalisations
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact & WhatsApp -->
    <section class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-sm p-8 text-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4">🚀 Prêt à démarrer votre projet ?</h2>
            <p class="text-xl mb-8 opacity-90">
                Discutons de votre projet lors d'une consultation vidéo WhatsApp ou contactez-moi directement.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('consultations.index') }}" 
                   class="inline-flex items-center bg-white text-green-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-gray-50 transition-all shadow-lg">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.520-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448c6.553 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    Réserver une consultation
                </a>
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white hover:text-green-600 transition-all">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact gratuit
                </a>
            </div>

            <div class="mt-8 text-sm opacity-75">
                📧 mekde@hotmail.fr • 📱 +33 7 48 66 28 87
            </div>
        </div>
    </section>
</x-app-layout>
