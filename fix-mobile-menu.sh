#!/bin/bash

echo "📱 Correction du menu déroulant mobile pour Portfolio Halick"
echo "================================================"

# Compiler les assets
echo "🔧 Compilation des assets..."
npm run build

# Vérifier que les fichiers existent
echo "✅ Vérification des fichiers..."

if [ -f "resources/views/layouts/navigation.blade.php" ]; then
    echo "✓ navigation.blade.php mis à jour"
else
    echo "❌ navigation.blade.php manquant"
fi

if [ -f "resources/js/navigation.js" ]; then
    echo "✓ navigation.js créé"
else
    echo "❌ navigation.js manquant"
fi

if [ -f "resources/css/navigation.css" ]; then
    echo "✓ navigation.css créé"
else
    echo "❌ navigation.css manquant"
fi

echo ""
echo "📦 Fichiers à envoyer via FileZilla :"
echo "======================================"
echo "1. resources/views/layouts/navigation.blade.php"
echo "2. resources/js/navigation.js (nouveau)"
echo "3. resources/js/app.js (modifié)"
echo "4. resources/css/navigation.css (nouveau)"
echo "5. public/build/ (après npm run build)"
echo ""
echo "🚀 Le menu déroulant devrait maintenant fonctionner sur mobile !"
echo "   - Touch/tap pour ouvrir"
echo "   - Hover pour desktop"
echo "   - Responsive design"
echo "   - Accessibilité améliorée"
