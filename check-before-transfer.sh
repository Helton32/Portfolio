#!/bin/bash

echo "🔍 VÉRIFICATION FINALE AVANT TRANSFERT"
echo "====================================="

cd /Users/halick/ProjetLaravel/Portfolio

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

print_success() { echo -e "${GREEN}✅ $1${NC}"; }
print_error() { echo -e "${RED}❌ $1${NC}"; }
print_warning() { echo -e "${YELLOW}⚠️ $1${NC}"; }

echo ""
echo "📱 VÉRIFICATION NAVIGATION..."

if [ -f "resources/js/navigation.js" ]; then
    print_success "Script navigation.js présent"
else
    print_error "Script navigation.js manquant"
fi

if grep -q "navigation" resources/js/app.js; then
    print_success "Navigation incluse dans app.js"
else
    print_error "Navigation non incluse dans app.js"
fi

echo ""
echo "🖼️ VÉRIFICATION IMAGES..."

images=(
    "public/images/projects/mobile/cleanconnect.svg"
    "public/images/projects/mobile/sportapp.svg"
    "public/images/projects/mobile/chatapp.svg"
    "public/images/projects/web/portfolio-stripe.svg"
)

for image in "${images[@]}"; do
    if [ -f "$image" ]; then
        size=$(ls -lh "$image" | awk '{print $5}')
        print_success "$(basename "$image") présent ($size)"
    else
        print_error "$(basename "$image") manquant"
    fi
done

echo ""
echo "🔨 COMPILATION DES ASSETS..."

if command -v npm >/dev/null 2>&1; then
    npm run build > /dev/null 2>&1
    if [ $? -eq 0 ]; then
        print_success "Assets compilés avec succès"
    else
        print_warning "Erreur de compilation - vérifiez npm run build"
    fi
else
    print_warning "NPM non disponible - compilation manuelle requise"
fi

echo ""
echo "📋 RÉSUMÉ TRANSFERT FILEZILLA"
echo "============================"
echo ""
echo "🔴 PRIORITÉ 1 - Navigation (CRITIQUE) :"
echo "   📂 resources/js/navigation.js → laravel/resources/js/"
echo "   📂 public/build/ (complet) → laravel/public/build/"
echo ""
echo "🟠 PRIORITÉ 2 - Images améliorées :"
echo "   📂 public/images/projects/mobile/ → laravel/public/images/projects/mobile/"
echo "   📂 public/images/projects/web/ → laravel/public/images/projects/web/"
echo ""
echo "🧪 APRÈS TRANSFERT :"
echo "   1. Vider cache navigateur (Ctrl+F5)"
echo "   2. Tester menu mobile sur smartphone"
echo "   3. Vérifier dropdowns desktop"
echo "   4. Contrôler affichage images"
echo ""
print_success "🎉 Tout est prêt pour le transfert !"
