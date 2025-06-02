#!/bin/bash

echo "📱 INTÉGRATION DES VRAIES CAPTURES CHATAPP"
echo "========================================"

cd /Users/halick/ProjetLaravel/Portfolio

# Chercher les captures sur le bureau
DESKTOP_PATH="/Users/halick/Desktop"
IMAGES_PATH="public/images/projects/mobile"

echo "🔍 Recherche des captures ChatApp sur le bureau..."

# Rechercher les fichiers d'images récents
find "$DESKTOP_PATH" -name "*.png" -o -name "*.jpg" -o -name "*.jpeg" | head -5

echo ""
echo "📋 INSTRUCTIONS POUR UTILISER VOS VRAIES CAPTURES :"
echo ""
echo "1. 📁 Localisez vos 4 captures ChatApp sur le bureau"
echo "2. 🖼️  Renommez-les :"
echo "   • Image 1 (connexion) → chatapp-login.png"
echo "   • Image 2 (profil) → chatapp-profile.png" 
echo "   • Image 3 (demandes) → chatapp-requests.png"
echo "   • Image 4 (amis) → chatapp-friends.png"
echo ""
echo "3. 📂 Copiez-les dans le dossier :"
echo "   /Users/halick/ProjetLaravel/Portfolio/public/images/projects/mobile/"
echo ""
echo "4. ✏️  Modifiez welcome.blade.php pour utiliser les vraies images :"
echo "   Remplacez : images/projects/mobile/chatapp.svg"
echo "   Par : images/projects/mobile/chatapp-friends.png"
echo ""
echo "5. 🎨 Optionnel : Créez un mockup composite avec les 4 écrans"

# Vérifier si les images existent déjà
if [ -f "$IMAGES_PATH/chatapp-friends.png" ]; then
    echo "✅ Image ChatApp trouvée : chatapp-friends.png"
else
    echo "⚠️  Aucune vraie capture trouvée dans le projet"
fi

echo ""
echo "🚀 AVANTAGES DES VRAIES CAPTURES :"
echo "• 📱 Authenticité 100%"
echo "• 🎯 Crédibilité maximale"
echo "• 📊 Preuves visuelles de fonctionnement"
echo "• 💼 Impact professionnel renforcé"
