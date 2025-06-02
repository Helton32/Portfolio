#!/bin/bash

echo "📸 Génération des images pour les réalisations"
echo "=============================================="

# Créer les dossiers si nécessaire
mkdir -p public/images/projects/mobile
mkdir -p public/images/projects/web

echo "✅ Dossiers créés"

# Instructions pour sauvegarder les images SVG
echo ""
echo "📁 Images à sauvegarder depuis les artifacts :"
echo "=============================================="
echo ""
echo "1. CleanConnect App (violet/indigo) :"
echo "   → public/images/projects/mobile/cleanconnect.svg"
echo ""
echo "2. SportApp (vert) :"
echo "   → public/images/projects/mobile/sportapp.svg"
echo ""
echo "3. ChatApp + Games (rouge/rose) :"
echo "   → public/images/projects/mobile/chatapp.svg"
echo ""
echo "4. Portfolio + Stripe (bleu) :"
echo "   → public/images/projects/web/portfolio-stripe.svg"
echo ""
echo "5. Projets Web Divers (gris) :"
echo "   → public/images/projects/web/web-projects.svg"
echo ""
echo "🔧 Prochaine étape : Mettre à jour welcome.blade.php"
echo "pour utiliser ces nouvelles images"
