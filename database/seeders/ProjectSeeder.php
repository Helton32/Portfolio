<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Applications Mobiles React Native
        Project::create([
            'title' => 'CleanConnect Mobile App',
            'description' => 'Application mobile complète pour la mise en relation entre clients et prestataires de services de nettoyage. Interface unique avec thème de fée pour une expérience "ménage comme par magie". Fonctionnalités : authentification sécurisée, gestion des jobs, chat temps réel, géolocalisation, paiements Stripe, notifications push.',
            'category' => 'mobile',
            'technologies' => 'React Native,Redux Toolkit,Laravel,Stripe,Firebase,Pusher,SVG,TypeScript',
            'url' => 'https://github.com/Helton32/CleanConnectApp',
            'completion_date' => Carbon::parse('2024-11-15'),
            'image_path' => 'cleanconnect-mobile.jpg'
        ]);

        Project::create([
            'title' => 'SportApp - Fitness Tracker',
            'description' => 'Application mobile de gestion sportive et fitness permettant aux utilisateurs de suivre leurs performances, gérer leur profil détaillé avec données corporelles (poids, âge), et bénéficier d\'une interface intuitive. Backend Laravel robuste avec authentification Sanctum.',
            'category' => 'mobile',
            'technologies' => 'React Native,TypeScript,Laravel API,Sanctum,Axios,AsyncStorage,React Navigation',
            'url' => 'https://github.com/Helton32/Sport',
            'completion_date' => Carbon::parse('2024-10-20'),
            'image_path' => 'sportapp-mobile.jpg'
        ]);

        Project::create([
            'title' => 'ChatApp - Messagerie + Jeux',
            'description' => 'Application de messagerie révolutionnaire intégrant 5 mini-jeux multijoueurs (Tic Tac Toe, Puissance 4, Pierre-Papier-Ciseaux, Memory, Snake). Messagerie temps réel, partage de médias, mode sombre/clair, indicateurs de lecture. Architecture Firebase complète.',
            'category' => 'mobile',
            'technologies' => 'React Native,TypeScript,Firebase,Firestore,Cloud Functions,Redux,React Context',
            'url' => 'https://github.com/Helton32/chatapp',
            'completion_date' => Carbon::parse('2024-12-01'),
            'image_path' => 'chatapp-mobile.jpg'
        ]);

        // Sites Web Laravel
        Project::create([
            'title' => 'CleanConnect Backend API',
            'description' => 'API Laravel complète pour l\'application CleanConnect. Authentification Sanctum, gestion des utilisateurs (clients/cleaners), système de jobs avec statuts, chat temps réel avec Pusher, intégration Stripe pour les paiements, notifications, gestion des disponibilités.',
            'category' => 'web',
            'technologies' => 'Laravel,PHP,MySQL,Sanctum,Pusher,Stripe API,Laravel Echo,Queue Jobs',
            'url' => 'https://github.com/Helton32/cleanconnect-backend',
            'completion_date' => Carbon::parse('2024-11-10'),
            'image_path' => 'cleanconnect-api.jpg'
        ]);

        Project::create([
            'title' => 'Sport API - Backend Fitness',
            'description' => 'API Laravel dédiée à l\'application SportApp. Gestion des profils utilisateurs avec données corporelles, authentification sécurisée, validation des données, endpoints RESTful optimisés. Configuration CORS pour le développement mobile cross-platform.',
            'category' => 'web',
            'technologies' => 'Laravel,PHP,MySQL,Sanctum,Validation,CORS,RESTful API',
            'url' => 'https://github.com/Helton32/sport-api',
            'completion_date' => Carbon::parse('2024-10-15'),
            'image_path' => 'sport-api.jpg'
        ]);

        Project::create([
            'title' => 'Portfolio Laravel - Site Vitrine',
            'description' => 'Site portfolio moderne développé avec Laravel pour présenter mes réalisations. Interface d\'administration, gestion dynamique des projets, système de filtres, témoignages clients, section applications mobiles détaillée. Design responsive avec Tailwind CSS.',
            'category' => 'web',
            'technologies' => 'Laravel,Blade,Tailwind CSS,Alpine.js,MySQL,Vite,Authentication',
            'url' => 'https://github.com/Helton32/Portfolio',
            'completion_date' => Carbon::parse('2024-12-15'),
            'image_path' => 'portfolio-laravel.jpg'
        ]);

        // E-commerce Laravel (exemple)
        Project::create([
            'title' => 'E-Shop Premium - Laravel',
            'description' => 'Plateforme e-commerce complète développée avec Laravel. Gestion des produits, commandes, paiements Stripe, interface d\'administration, gestion des stocks, système de panier avancé, notifications email. Interface utilisateur moderne et responsive.',
            'category' => 'ecommerce',
            'technologies' => 'Laravel,PHP,MySQL,Stripe,Bootstrap,jQuery,Admin Panel,Email Queue',
            'url' => 'https://github.com/Helton32/eshop-laravel',
            'completion_date' => Carbon::parse('2024-09-30'),
            'image_path' => 'eshop-laravel.jpg'
        ]);

        // Application Web Laravel Avancée
        Project::create([
            'title' => 'TaskManager Enterprise',
            'description' => 'Application web de gestion de projets pour entreprises. Tableaux de bord dynamiques, gestion des équipes, attribution des tâches, suivi du temps, rapports avancés, notifications en temps réel. Architecture modulaire et scalable.',
            'category' => 'web',
            'technologies' => 'Laravel,Vue.js,MySQL,WebSockets,Charts.js,PDF Generation,Queue Jobs',
            'url' => 'https://github.com/Helton32/taskmanager-laravel',
            'completion_date' => Carbon::parse('2024-08-20'),
            'image_path' => 'taskmanager-laravel.jpg'
        ]);

        // API Laravel pour services externes
        Project::create([
            'title' => 'MedicalApp API - Laravel',
            'description' => 'API Laravel pour application médicale. Gestion des rendez-vous, profils patients/médecins, dossiers médicaux sécurisés, notifications SMS/Email, intégration calendrier. Conformité RGPD et sécurité renforcée.',
            'category' => 'web',
            'technologies' => 'Laravel,PHP,MySQL,JWT,SMS API,Email,Security,GDPR Compliance',
            'url' => 'https://github.com/Helton32/medical-api',
            'completion_date' => Carbon::parse('2024-07-10'),
            'image_path' => 'medical-api.jpg'
        ]);
    }
}
