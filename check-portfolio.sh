#!/bin/bash

echo "🔍 Vérification du Portfolio - Applications Mobiles & Laravel"
echo "============================================================"

# Vérification de la base de données
echo "📊 Vérification de la base de données..."
php artisan tinker --execute="
echo 'Projets dans la base: ' . App\Models\Project::count() . PHP_EOL;
echo 'Apps mobiles: ' . App\Models\Project::where('category', 'mobile')->count() . PHP_EOL;
echo 'Sites Laravel: ' . App\Models\Project::where('category', 'web')->count() . PHP_EOL;
echo 'E-commerce: ' . App\Models\Project::where('category', 'ecommerce')->count() . PHP_EOL;
"

# Vérification des routes
echo ""
echo "🛣️ Vérification des routes..."
php artisan route:list --name=portfolio
php artisan route:list --name=mobile-apps

# Vérification des vues
echo ""
echo "📄 Vérification des vues..."
if [ -f "resources/views/portfolio.blade.php" ]; then
    echo "✅ Vue portfolio.blade.php existe"
else
    echo "❌ Vue portfolio.blade.php manquante"
fi

if [ -f "resources/views/mobile-apps.blade.php" ]; then
    echo "✅ Vue mobile-apps.blade.php existe"
else
    echo "❌ Vue mobile-apps.blade.php manquante"
fi

if [ -f "resources/views/projects/show.blade.php" ]; then
    echo "✅ Vue projects/show.blade.php existe"
else
    echo "❌ Vue projects/show.blade.php manquante"
fi

# Vérification des contrôleurs
echo ""
echo "🎮 Vérification des contrôleurs..."
if [ -f "app/Http/Controllers/ProjectController.php" ]; then
    echo "✅ ProjectController existe"
else
    echo "❌ ProjectController manquant"
fi

if [ -f "app/Http/Controllers/MobileAppController.php" ]; then
    echo "✅ MobileAppController existe"
else
    echo "❌ MobileAppController manquant"
fi

# Vérification des assets
echo ""
echo "🎨 Vérification des assets..."
if [ -f "public/build/manifest.json" ]; then
    echo "✅ Assets compilés"
else
    echo "❌ Assets non compilés - Exécutez 'npm run build'"
fi

# Vérification des répertoires d'images
echo ""
echo "🖼️ Vérification des répertoires d'images..."
if [ -d "public/images/portfolio" ]; then
    echo "✅ Répertoire images/portfolio existe"
else
    echo "❌ Répertoire images/portfolio manquant"
fi

if [ -d "public/images/profile" ]; then
    echo "✅ Répertoire images/profile existe"
else
    echo "❌ Répertoire images/profile manquant"
fi

echo ""
echo "🚀 URLs disponibles:"
echo "   - http://127.0.0.1:8000/portfolio (Portfolio principal avec filtres dynamiques)"
echo "   - http://127.0.0.1:8000/mobile-apps (Applications mobiles détaillées)"
echo ""
echo "📱 Applications mobiles présentées:"
echo "   - CleanConnect (React Native + Laravel + Stripe + Firebase)"
echo "   - SportApp (React Native + TypeScript + Laravel API)"
echo "   - ChatApp (React Native + Firebase + 5 jeux intégrés)"
echo ""
echo "🌐 Sites Laravel présentés:"
echo "   - CleanConnect Backend API"
echo "   - Sport API Backend"
echo "   - Portfolio Laravel"
echo "   - TaskManager Enterprise"
echo "   - MedicalApp API"
echo ""
echo "✅ Vérification terminée !"
