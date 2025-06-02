<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# Portfolio Laravel - Applications Mobiles

Un portfolio moderne développé avec Laravel pour présenter mes réalisations en développement d'applications mobiles React Native.

## 🚀 Fonctionnalités

### Portfolio Principal
- Système de gestion de projets dynamique
- Interface d'administration pour ajouter/modifier des projets
- Filtrage par catégories (mobile, web, e-commerce)
- Témoignages clients
- Interface responsive

### Section Applications Mobiles Détaillée
- **CleanConnect** : Plateforme de services de nettoyage avec thème magique 🧚‍♀️
- **SportApp** : Application de gestion sportive et fitness 🏃‍♂️
- **ChatApp** : Messagerie moderne avec 5 jeux intégrés 💬

## 🛠️ Technologies Utilisées

### Backend
- **Laravel 10** : Framework PHP robuste
- **MySQL** : Base de données
- **Laravel Sanctum** : Authentification API
- **Blade Templates** : Moteur de templates

### Frontend
- **Tailwind CSS** : Framework CSS utilitaire
- **Alpine.js** : Framework JavaScript léger
- **Vite** : Build tool moderne

### Applications Mobiles Présentées
- **React Native** : Framework mobile cross-platform
- **TypeScript** : Typage statique JavaScript
- **Redux Toolkit** : Gestion d'état
- **Firebase** : Backend-as-a-Service
- **Laravel API** : Backend personnalisé

## 📱 Applications Mobiles Détaillées

### CleanConnect
```
Technologies: React Native, Redux Toolkit, Laravel, Stripe, Firebase, Pusher
Fonctionnalités:
✓ Authentification sécurisée via Laravel Sanctum
✓ Gestion complète des jobs de nettoyage  
✓ Chat temps réel avec Laravel Echo + Pusher
✓ Géolocalisation et recherche de proximité
✓ Paiements sécurisés avec Stripe
✓ Notifications push Firebase
```

### SportApp
```
Technologies: React Native, TypeScript, Laravel API, Sanctum
Fonctionnalités:
✓ Système d'authentification complet
✓ Gestion de profil utilisateur détaillé
✓ Suivi des données corporelles (poids, âge)
✓ Interface utilisateur intuitive
✓ Navigation fluide avec React Navigation
```

### ChatApp
```
Technologies: React Native, TypeScript, Firebase, Firestore, Cloud Functions
Fonctionnalités:
✓ Messagerie instantanée temps réel
✓ Partage de médias (images, photos, fichiers)
✓ 5 jeux multijoueurs intégrés
✓ Mode sombre/clair adaptatif
✓ Indicateurs de lecture et de frappe
```

## 🎮 Jeux Intégrés dans ChatApp

- 🎯 **Tic Tac Toe** (Morpion)
- 🔴 **Puissance 4**
- ✂️ **Pierre-Papier-Ciseaux**
- 🧠 **Memory** (cartes mémoire)
- 🐍 **Snake** (nouveau!)

## 📂 Structure du Projet

```
portfolio/
├── app/
│   ├── Http/Controllers/
│   │   ├── ProjectController.php
│   │   ├── MobileAppController.php
│   │   └── BackgroundController.php
│   └── Models/
│       └── Project.php
├── resources/
│   ├── views/
│   │   ├── mobile-apps.blade.php    # Page des apps mobiles
│   │   ├── portfolio.blade.php      # Portfolio principal
│   │   └── layouts/
│   ├── css/
│   │   └── app.css                  # Styles personnalisés
│   └── js/
├── routes/
│   └── web.php                      # Routes web
└── database/
    └── migrations/
```

## 🚀 Installation

1. **Cloner le dépôt**
```bash
git clone <repository-url>
cd portfolio
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Base de données**
```bash
php artisan migrate
```

5. **Build des assets**
```bash
npm run build
# ou pour le développement
npm run dev
```

6. **Lancer le serveur**
```bash
php artisan serve
```

## 🎨 Pages Disponibles

- `/` - Page d'accueil
- `/portfolio` - Portfolio principal avec filtres
- `/mobile-apps` - Applications mobiles détaillées
- `/about` - À propos
- `/contact` - Contact
- `/services` - Services

## 🔧 Fonctionnalités d'Administration

- Gestion des projets (CRUD)
- Upload d'images pour les projets
- Gestion des arrière-plans
- Authentification sécurisée

## 🎯 Compétences Démonstrées

### Développement Mobile
- React Native & TypeScript
- Redux Toolkit pour la gestion d'état
- Navigation cross-platform
- Intégration d'APIs REST

### Backend & API
- Laravel avec Sanctum
- Firebase & Firestore
- Pusher pour le temps réel
- Stripe pour les paiements

### DevOps & Qualité
- CI/CD avec GitHub Actions
- Tests automatisés (Jest)
- ESLint & Prettier
- Git Hooks avec Husky

## 📊 Statistiques des Projets

- **15+** dépendances par projet mobile
- **70%** couverture de tests (CleanConnect)
- **5** jeux intégrés (ChatApp)
- **3** plateformes supportées (iOS, Android, Web)

## 🌟 Fonctionnalités Uniques

- **CleanConnect** : Thème magique avec logo de fée
- **ChatApp** : Premier système de jeux multijoueurs intégré
- **SportApp** : Suivi corporel avancé

## 📧 Contact

Pour toute question ou collaboration, visitez la page `/contact` du portfolio.

## 📄 Licence

Ce projet est sous licence MIT.
