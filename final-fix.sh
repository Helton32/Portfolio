#!/bin/bash

echo "🔧 RÉSOLUTION COMPLÈTE DES PROBLÈMES DU PORTFOLIO"
echo "================================================="

cd /Users/halick/ProjetLaravel/Portfolio

# Vérifier que navigation.js est inclus dans app.js
echo "📱 Vérification de l'inclusion du script navigation..."
if ! grep -q "navigation.js" resources/js/app.js; then
    echo "import './navigation.js';" >> resources/js/app.js
    echo "✅ Script navigation ajouté à app.js"
fi

# Compilation des assets
echo "🔨 Compilation des assets..."
if command -v npm >/dev/null 2>&1; then
    npm run build
    echo "✅ Assets compilés"
else
    echo "⚠️ NPM non disponible - compilez manuellement"
fi

echo ""
echo "📋 FICHIERS À TRANSFÉRER VIA FILEZILLA :"
echo "========================================"
echo ""
echo "🔄 1. NAVIGATION CORRIGÉE :"
echo "   📁 Source : resources/js/navigation.js"
echo "   📁 Destination : laravel/resources/js/navigation.js"
echo "   📁 Source : public/build/ (dossier complet)"
echo "   📁 Destination : laravel/public/build/"
echo ""
echo "🖼️ 2. IMAGES AMÉLIORÉES :"
echo "   📁 Source : public/images/projects/mobile/cleanconnect.svg"
echo "   📁 Destination : laravel/public/images/projects/mobile/cleanconnect.svg"
echo "   📁 Source : public/images/projects/mobile/sportapp.svg"  
echo "   📁 Destination : laravel/public/images/projects/mobile/sportapp.svg"
echo "   📁 Source : public/images/projects/mobile/chatapp.svg"
echo "   📁 Destination : laravel/public/images/projects/mobile/chatapp.svg"
echo "   📁 Source : public/images/projects/web/portfolio-stripe.svg"
echo "   📁 Destination : laravel/public/images/projects/web/portfolio-stripe.svg"
echo ""
echo "🚀 3. APRÈS LE TRANSFERT :"
echo "   1. 🌐 Ouvrir votre portfolio"
echo "   2. 🔄 Vider le cache (Ctrl+F5 ou Cmd+Shift+R)"
echo "   3. 📱 Tester les menus déroulants sur mobile"
echo "   4. 🖼️ Vérifier l'affichage des nouvelles images"
echo "   5. 🧪 Tester sur différents appareils"
echo ""
echo "🆘 EN CAS DE PROBLÈME :"
echo "   • Ouvrir la console navigateur (F12)"
echo "   • Taper : debugNavigation()"
echo "   • Vérifier les erreurs JavaScript"
echo ""
echo "✅ Toutes les corrections sont prêtes !"
