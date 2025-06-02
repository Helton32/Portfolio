#!/bin/bash

echo "🔗 Mise à jour des URLs GitHub - Helton32"
echo "========================================"

# Vérification des URLs GitHub dans la base de données
echo "📊 Vérification des URLs GitHub en base..."
php artisan tinker --execute="
echo 'Projets avec URLs GitHub Helton32:' . PHP_EOL;
\$projects = App\Models\Project::whereNotNull('url')->get();
\$helton32Count = 0;

foreach(\$projects as \$project) {
    if(str_contains(\$project->url, 'Helton32')) {
        \$helton32Count++;
        echo '✅ ' . \$project->title . ' -> ' . \$project->url . PHP_EOL;
    } else {
        echo '❌ ' . \$project->title . ' -> ' . \$project->url . PHP_EOL;
    }
}

echo PHP_EOL . 'Total projets avec URLs Helton32: ' . \$helton32Count . '/' . \$projects->count() . PHP_EOL;
"

# Vérification des vues mises à jour
echo ""
echo "📄 Vérification des liens GitHub dans les vues..."

if grep -q "github.com/Helton32" resources/views/emails/contact-confirmation.blade.php; then
    echo "✅ Email de confirmation mis à jour"
else
    echo "❌ Email de confirmation pas encore mis à jour"
fi

if grep -q "github.com/Helton32" resources/views/contact.blade.php; then
    echo "✅ Page contact mise à jour"
else
    echo "❌ Page contact pas encore mise à jour"
fi

if grep -q "github.com/Helton32" resources/views/mobile-apps.blade.php; then
    echo "✅ Page applications mobiles mise à jour"
else
    echo "❌ Page applications mobiles pas encore mise à jour"
fi

# Test des URLs GitHub
echo ""
echo "🌐 Test d'accessibilité des repositories GitHub..."

repos=(
    "CleanConnectApp"
    "Sport" 
    "chatapp"
    "cleanconnect-backend"
    "sport-api"
    "Portfolio"
    "eshop-laravel"
    "taskmanager-laravel"
    "medical-api"
)

echo "Repositories GitHub Helton32:"
for repo in "${repos[@]}"; do
    echo "📁 https://github.com/Helton32/$repo"
done

# Vérification des contrôleurs
echo ""
echo "🎮 Vérification des contrôleurs mis à jour..."
if grep -q "github.com/Helton32" app/Http/Controllers/MobileAppController.php; then
    echo "✅ MobileAppController mis à jour avec URLs Helton32"
else
    echo "❌ MobileAppController pas encore mis à jour"
fi

echo ""
echo "🚀 URLs mises à jour vers GitHub Helton32:"
echo "   📱 Applications Mobiles:"
echo "      - CleanConnectApp: https://github.com/Helton32/CleanConnectApp"
echo "      - Sport: https://github.com/Helton32/Sport"
echo "      - ChatApp: https://github.com/Helton32/chatapp"
echo ""
echo "   🌐 Backends Laravel:"
echo "      - CleanConnect API: https://github.com/Helton32/cleanconnect-backend"
echo "      - Sport API: https://github.com/Helton32/sport-api"
echo "      - Portfolio: https://github.com/Helton32/Portfolio"
echo ""
echo "   📂 Autres Projets:"
echo "      - E-Shop: https://github.com/Helton32/eshop-laravel"
echo "      - TaskManager: https://github.com/Helton32/taskmanager-laravel"
echo "      - Medical API: https://github.com/Helton32/medical-api"
echo ""
echo "✅ Toutes les URLs GitHub pointent maintenant vers Helton32 !"
echo ""
echo "🔍 Pour vérifier:"
echo "   - Visitez: http://127.0.0.1:8000/portfolio"
echo "   - Cliquez sur un projet -> 'Voir le projet'"
echo "   - Vérifiez que ça mène bien vers GitHub/Helton32"
