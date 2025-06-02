#!/bin/bash

echo "🎨 Finalisation des images pour les réalisations"
echo "=============================================="

# Vérifier que tous les fichiers images sont créés
echo "📋 Vérification des fichiers images..."

FILES=(
    "public/images/projects/mobile/cleanconnect.svg"
    "public/images/projects/mobile/sportapp.svg"
    "public/images/projects/mobile/chatapp.svg"
    "public/images/projects/web/portfolio-stripe.svg"
    "public/images/projects/web/web-projects.svg"
)

ALL_PRESENT=true

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file"
    else
        echo "❌ $file - MANQUANT"
        ALL_PRESENT=false
    fi
done

echo ""

if [ "$ALL_PRESENT" = true ]; then
    echo "🎉 Toutes les images sont créées !"
    echo ""
    echo "📦 Prêt pour le déploiement FileZilla :"
    echo "======================================"
    echo ""
    echo "1. 📁 Dossier à uploader :"
    echo "   public/images/projects/ → laravel/public/images/projects/"
    echo ""
    echo "2. 📄 Fichier modifié :"
    echo "   resources/views/welcome.blade.php → laravel/resources/views/welcome.blade.php"
    echo ""
    echo "🎯 Résultat : Images personnalisées pour toutes vos réalisations"
    echo "   • CleanConnect (violet) 🧚‍♀️"
    echo "   • SportApp (vert) 🏃‍♂️"
    echo "   • ChatApp (rouge) 💬"
    echo "   • Portfolio + Stripe (bleu) 💳"
    echo "   • Projets Web (gris) 🛠️"
    echo ""
    echo "✨ Votre page d'accueil va avoir un impact visuel professionnel !"
else
    echo "❌ Certaines images sont manquantes. Veuillez les créer d'abord."
fi

echo ""
echo "📖 Consultez le guide de déploiement pour les instructions détaillées."
