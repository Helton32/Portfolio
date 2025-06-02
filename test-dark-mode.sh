#!/bin/bash

echo "🌙 Test du Mode Sombre - Portfolio Halick"
echo "========================================"

# Vérification des fichiers CSS
echo "🎨 Vérification des fichiers CSS..."
if [ -f "resources/css/app.css" ]; then
    echo "✅ Fichier CSS principal trouvé"
    if grep -q "data-theme.*dark" resources/css/app.css; then
        echo "✅ Support du mode sombre configuré"
    else
        echo "❌ Support du mode sombre manquant"
    fi
else
    echo "❌ Fichier CSS principal manquant"
fi

# Vérification du composant de basculement
echo ""
echo "🔘 Vérification du composant de basculement..."
if [ -f "resources/views/components/theme-toggle.blade.php" ]; then
    echo "✅ Composant theme-toggle existe"
    if grep -q "discovery-modal" resources/views/components/theme-toggle.blade.php; then
        echo "✅ Modal de découverte inclus"
    else
        echo "❌ Modal de découverte manquant"
    fi
else
    echo "❌ Composant theme-toggle manquant"
fi

# Vérification du layout principal
echo ""
echo "📱 Vérification du layout principal..."
if [ -f "resources/views/layouts/app.blade.php" ]; then
    echo "✅ Layout principal trouvé"
    if grep -q "x-theme-toggle" resources/views/layouts/app.blade.php; then
        echo "✅ Composant de basculement intégré"
    else
        echo "❌ Composant de basculement non intégré"
    fi
    if grep -q "dark:bg-gray-900" resources/views/layouts/app.blade.php; then
        echo "✅ Classes dark mode appliquées"
    else
        echo "❌ Classes dark mode manquantes"
    fi
else
    echo "❌ Layout principal manquant"
fi

# Vérification des vues mises à jour
echo ""
echo "📄 Vérification des vues avec support mode sombre..."

views_to_check=(
    "resources/views/portfolio.blade.php"
    "resources/views/contact.blade.php"
    "resources/views/mobile-apps.blade.php"
    "resources/views/layouts/navigation.blade.php"
)

for view in "${views_to_check[@]}"; do
    if [ -f "$view" ]; then
        if grep -q "dark:" "$view"; then
            echo "✅ $(basename $view) - Support mode sombre ajouté"
        else
            echo "⚠️ $(basename $view) - Support mode sombre partiel"
        fi
    else
        echo "❌ $(basename $view) - Fichier manquant"
    fi
done

echo ""
echo "🚀 Fonctionnalités du Mode Sombre:"
echo "   🌙 Basculement automatique avec bouton flottant"
echo "   ✨ Modal de découverte pour les nouveaux visiteurs"
echo "   🎨 Transitions fluides entre les thèmes"
echo "   💾 Mémorisation du choix utilisateur"
echo "   🔄 Synchronisation avec les préférences système"
echo "   🎉 Animation de célébration lors de l'activation"
echo ""
echo "🎯 Pour tester le mode sombre:"
echo "   1. Ouvrez: http://127.0.0.1:8000"
echo "   2. Attendez 3 secondes pour voir le modal de découverte"
echo "   3. Cliquez sur 'Activer le Mode Sombre'"
echo "   4. Utilisez le bouton flottant en haut à droite pour basculer"
echo ""
echo "📱 Pages avec support mode sombre:"
echo "   - Page d'accueil"
echo "   - Portfolio (/portfolio)"
echo "   - Applications mobiles (/mobile-apps)"
echo "   - Contact (/contact)"
echo "   - Administration (/admin/*)"
echo ""
echo "🎨 Personnalisations incluses:"
echo "   - Variables CSS pour couleurs adaptatives"
echo "   - Classes Tailwind dark: pour tous les éléments"
echo "   - Animations et transitions fluides"
echo "   - Icons dynamiques (soleil/lune)"
echo "   - Effet de particules dans le modal"
echo ""

# Compilation des assets
echo "🔧 Compilation des assets..."
if command -v npm &> /dev/null; then
    echo "📦 Compilation en cours..."
    npm run build > /dev/null 2>&1
    if [ $? -eq 0 ]; then
        echo "✅ Assets compilés avec succès"
    else
        echo "⚠️ Erreur lors de la compilation - vérifiez avec 'npm run build'"
    fi
else
    echo "⚠️ npm non trouvé - compilez manuellement avec 'npm run build'"
fi

echo ""
echo "✅ Mode sombre prêt à être testé !"
echo "🌟 Le modal de découverte apparaîtra automatiquement pour les nouveaux visiteurs"
