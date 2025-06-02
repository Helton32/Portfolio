<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MobileAppController extends Controller
{
    /**
     * Affiche la page des applications mobiles
     */
    public function index()
    {
        // Données des applications mobiles
        $apps = [
            [
                'id' => 'cleanconnect',
                'name' => 'CleanConnect',
                'subtitle' => 'Plateforme de services de nettoyage avec thème magique',
                'description' => 'Application mobile complète pour la mise en relation entre clients et prestataires de services de nettoyage, avec une interface unique à thème de fée.',
                'icon' => '🧚‍♀️',
                'color' => 'from-indigo-600 to-purple-700',
                'technologies' => [
                    'React Native',
                    'Redux Toolkit', 
                    'Laravel',
                    'Stripe',
                    'Firebase',
                    'Pusher',
                    'SVG'
                ],
                'features' => [
                    'Authentification sécurisée via Laravel Sanctum',
                    'Gestion complète des jobs de nettoyage',
                    'Chat temps réel avec Laravel Echo + Pusher',
                    'Géolocalisation et recherche de proximité',
                    'Paiements sécurisés avec Stripe',
                    'Notifications push Firebase',
                    'Gestion des disponibilités avec calendrier'
                ],
                'stats' => [
                    ['number' => '15+', 'label' => 'Dépendances'],
                    ['number' => '70%', 'label' => 'Couverture Tests']
                ],
                'architecture' => 'Application structurée avec Redux Toolkit pour la gestion d\'état, architecture modulaire par fonctionnalités, CI/CD avec GitHub Actions, et tests automatisés avec Jest.',
                'special_feature' => 'Interface unique avec logo de fée pour une expérience "ménage comme par magie"',
                'github_url' => 'https://github.com/Helton32/CleanConnectApp',
                'demo_url' => 'https://github.com/Helton32/cleanconnect-backend'
            ],
            [
                'id' => 'sportapp',
                'name' => 'SportApp',
                'subtitle' => 'Application de gestion sportive et fitness',
                'description' => 'Application mobile dédiée à la gestion des activités sportives et au suivi des performances physiques des utilisateurs.',
                'icon' => '🏃‍♂️',
                'color' => 'from-green-600 to-teal-700',
                'technologies' => [
                    'React Native',
                    'TypeScript',
                    'Laravel API',
                    'Sanctum',
                    'Axios',
                    'AsyncStorage'
                ],
                'features' => [
                    'Système d\'authentification complet',
                    'Gestion de profil utilisateur détaillé',
                    'Suivi des données corporelles (poids, âge)',
                    'Interface utilisateur intuitive',
                    'Navigation fluide avec React Navigation',
                    'Indicateurs de progression visuels'
                ],
                'stats' => [
                    ['number' => '12+', 'label' => 'Dépendances'],
                    ['number' => '3', 'label' => 'Écrans Principaux']
                ],
                'architecture' => 'API Laravel robuste avec authentification Sanctum, gestion des profils utilisateurs, validation des données, et configuration CORS pour le développement mobile.',
                'github_url' => 'https://github.com/Helton32/Sport',
                'demo_url' => 'https://github.com/Helton32/sport-api'
            ],
            [
                'id' => 'chatapp',
                'name' => 'ChatApp',
                'subtitle' => 'Messagerie moderne avec jeux intégrés',
                'description' => 'Application de messagerie instantanée révolutionnaire intégrant des mini-jeux multijoueurs pour enrichir l\'expérience utilisateur.',
                'icon' => '💬',
                'color' => 'from-pink-600 to-rose-700',
                'technologies' => [
                    'React Native',
                    'TypeScript',
                    'Firebase',
                    'Firestore',
                    'Cloud Functions',
                    'Redux'
                ],
                'features' => [
                    'Messagerie instantanée temps réel',
                    'Partage de médias (images, photos, fichiers)',
                    '5 jeux multijoueurs (Tic Tac Toe, Puissance 4, etc.)',
                    'Mode sombre/clair adaptatif',
                    'Indicateurs de lecture et de frappe',
                    'Gestion des contacts et statuts',
                    'Nouveau jeu Snake ajouté récemment'
                ],
                'stats' => [
                    ['number' => '5', 'label' => 'Jeux Intégrés'],
                    ['number' => '2', 'label' => 'Thèmes UI']
                ],
                'architecture' => 'Application full-stack avec Firebase/Firestore pour la base de données temps réel, Cloud Functions pour la logique serveur, authentification Firebase, et architecture modulaire par fonctionnalités avec contextes React.',
                'special_feature' => '5 jeux multijoueurs intégrés pour divertir vos conversations !',
                'games' => [
                    ['icon' => '🎯', 'name' => 'Tic Tac Toe (Morpion)'],
                    ['icon' => '🔴', 'name' => 'Puissance 4'],
                    ['icon' => '✂️', 'name' => 'Pierre-Papier-Ciseaux'],
                    ['icon' => '🧠', 'name' => 'Memory (cartes mémoire)'],
                    ['icon' => '🐍', 'name' => 'Snake', 'new' => true]
                ],
                'github_url' => 'https://github.com/Helton32/chatapp',
                'demo_url' => 'https://github.com/Helton32/chatapp'
            ]
        ];

        return view('mobile-apps', compact('apps'));
    }

    /**
     * Affiche le détail d'une application mobile
     */
    public function show($id)
    {
        // Cette méthode peut être utilisée pour afficher les détails d'une app spécifique
        // Pour l'instant, on redirige vers la page principale
        return redirect()->route('mobile-apps');
    }
}
