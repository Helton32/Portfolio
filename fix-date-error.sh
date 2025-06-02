#!/bin/bash

echo "🔧 Test de correction de l'erreur de formatage des dates"
echo "====================================================="

# Test de la base de données
echo "📊 Test des dates dans la base de données..."
php artisan tinker --execute="
\$project = App\Models\Project::first();
echo 'Test du projet: ' . \$project->title . PHP_EOL;
echo 'Date brute: ' . \$project->completion_date . PHP_EOL;
echo 'Type: ' . gettype(\$project->completion_date) . PHP_EOL;
if(is_object(\$project->completion_date) && method_exists(\$project->completion_date, 'format')) {
    echo '✅ La date peut être formatée' . PHP_EOL;
    echo 'Format M Y: ' . \$project->completion_date->format('M Y') . PHP_EOL;
} else {
    echo '❌ Problème avec le formatage de date' . PHP_EOL;
}
"

# Test du modèle
echo ""
echo "🎯 Test des accessors du modèle..."
php artisan tinker --execute="
\$project = App\Models\Project::first();
echo 'Technologies Array: ';
print_r(\$project->getTechnologiesArrayAttribute());
echo 'Cast working: ' . (\$project->completion_date instanceof \Carbon\Carbon ? 'Yes' : 'No') . PHP_EOL;
"

# Vérification des vues
echo ""
echo "📄 Vérification des vues mises à jour..."
if grep -q "is_object.*completion_date" resources/views/portfolio.blade.php; then
    echo "✅ Portfolio view mise à jour avec vérification de sécurité"
else
    echo "❌ Portfolio view pas encore mise à jour"
fi

if grep -q "is_object.*completion_date" resources/views/projects/show.blade.php; then
    echo "✅ Project show view mise à jour avec vérification de sécurité"
else
    echo "❌ Project show view pas encore mise à jour"
fi

echo ""
echo "🚀 Test de chargement de la page..."
echo "Vous pouvez maintenant tester: http://127.0.0.1:8000/portfolio"
echo ""
echo "✅ Corrections appliquées:"
echo "   - Modèle Project avec cast 'date' pour completion_date"
echo "   - Vérifications de sécurité dans les vues"
echo "   - Accessors pour formatage sécurisé"
echo "   - Migration pour nettoyer les données"
echo ""
echo "🔍 Si l'erreur persiste, vérifiez:"
echo "   - php artisan cache:clear"
echo "   - php artisan config:clear"
echo "   - php artisan view:clear"
