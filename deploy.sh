#!/bin/bash

# Script de déploiement pour le portfolio

echo "🚀 Déploiement du Portfolio - Applications Mobiles"
echo "================================================="

# Vérification des dépendances
echo "📋 Vérification des dépendances..."
if ! command -v php &> /dev/null; then
    echo "❌ PHP n'est pas installé"
    exit 1
fi

if ! command -v npm &> /dev/null; then
    echo "❌ npm n'est pas installé"
    exit 1
fi

# Installation des dépendances
echo "📦 Installation des dépendances..."
composer install --no-dev --optimize-autoloader
npm ci

# Configuration
echo "⚙️ Configuration..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
    echo "🔑 Clé d'application générée"
fi

# Base de données
echo "🗄️ Configuration de la base de données..."
php artisan migrate --force

# Build des assets
echo "🎨 Compilation des assets..."
npm run build

# Cache et optimisations
echo "🚀 Optimisations..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
echo "🔐 Configuration des permissions..."
chmod -R 755 storage bootstrap/cache

echo "✅ Déploiement terminé avec succès!"
echo ""
echo "📱 Pages disponibles:"
echo "   - /portfolio : Portfolio principal"
echo "   - /mobile-apps : Applications mobiles détaillées"
echo "   - /about : À propos"
echo "   - /contact : Contact"
echo ""
echo "🎯 Applications présentées:"
echo "   - CleanConnect (React Native + Laravel)"
echo "   - SportApp (React Native + TypeScript)" 
echo "   - ChatApp (React Native + Firebase + 5 jeux)"
echo ""
echo "Pour lancer le serveur de développement:"
echo "php artisan serve"
