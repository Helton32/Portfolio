#!/bin/bash

echo "📱 COPIE DES VRAIES CAPTURES CHATAPP"
echo "==================================="

# Aller sur le bureau
cd /Users/halick/Desktop

echo "🔍 Fichiers trouvés sur le bureau :"
ls -la *.png | tail -5

echo ""
echo "📋 INSTRUCTIONS MANUELLES :"
echo ""
echo "1. 📂 Ouvrir le Finder"
echo "2. 📁 Aller sur le Bureau (/Users/halick/Desktop)"
echo "3. 🔍 Localiser vos 4 captures ChatApp récentes"
echo "4. 📋 Sélectionner et copier (Cmd+C)"
echo "5. 📂 Aller dans le dossier :"
echo "   /Users/halick/ProjetLaravel/Portfolio/public/images/projects/mobile/"
echo "6. 📋 Coller (Cmd+V)"
echo "7. ✏️  Renommer :"
echo "   • Image connexion → chatapp-login.png"
echo "   • Image profil → chatapp-profile.png"
echo "   • Image demandes → chatapp-requests.png"
echo "   • Image amis → chatapp-friends.png"
echo ""
echo "🔧 MODIFICATION DU CODE :"
echo "Fichier : resources/views/welcome.blade.php"
echo "Ligne ~146 :"
echo "Remplacer : images/projects/mobile/chatapp.svg"
echo "Par : images/projects/mobile/chatapp-friends.png"
echo ""
echo "📤 TRANSFERT FILEZILLA :"
echo "• Uploader les nouvelles images PNG"
echo "• Uploader welcome.blade.php modifié"
echo ""
echo "🎉 Résultat : Vraies captures de votre ChatApp dans le portfolio !"
