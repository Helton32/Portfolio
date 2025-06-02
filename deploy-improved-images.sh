#!/bin/bash

# 🎨 Script de déploiement des images améliorées du portfolio
# Auteur: Assistant IA pour Halick
# Date: $(date)

set -e  # Arrêter le script en cas d'erreur

echo "🎨 DÉPLOIEMENT DES IMAGES AMÉLIORÉES DU PORTFOLIO"
echo "================================================="

# Configuration
PROJECT_ROOT="/Users/halick/ProjetLaravel/Portfolio"IMAGES_DIR="$PROJECT_ROOT/public/images/projects"
BACKUP_DIR="$PROJECT_ROOT/backup_images_$(date +%Y%m%d_%H%M%S)"

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction d'affichage coloré
print_success() { echo -e "${GREEN}✅ $1${NC}"; }
print_info() { echo -e "${BLUE}ℹ️  $1${NC}"; }
print_warning() { echo -e "${YELLOW}⚠️  $1${NC}"; }
print_error() { echo -e "${RED}❌ $1${NC}"; }

# Vérification de l'existence du projet
if [ ! -d "$PROJECT_ROOT" ]; then
    print_error "Le répertoire du projet n'existe pas: $PROJECT_ROOT"
    exit 1
fi

print_info "Répertoire du projet: $PROJECT_ROOT"

# Étape 1: Sauvegarde des images actuelles
echo ""
echo "📦 ÉTAPE 1: Sauvegarde des images actuelles"
echo "============================================"

if [ -d "$IMAGES_DIR" ]; then
    print_info "Création du backup dans: $BACKUP_DIR"
    mkdir -p "$BACKUP_DIR"
    cp -r "$IMAGES_DIR" "$BACKUP_DIR/"
    print_success "Backup créé avec succès"
else
    print_warning "Répertoire d'images introuvable, création..."
    mkdir -p "$IMAGES_DIR/mobile"
    mkdir -p "$IMAGES_DIR/web"
fi

# Étape 2: Création des nouvelles images améliorées
echo ""
echo "🎨 ÉTAPE 2: Création des images améliorées"
echo "=========================================="

# CleanConnect amélioré
print_info "Création de CleanConnect amélioré..."
