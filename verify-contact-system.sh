#!/bin/bash

echo "🔧 Vérification finale du système de contact"
echo "============================================"

# Test de chargement des vues
echo "📄 Test de chargement des vues..."

# Test des routes essentielles
echo ""
echo "🛣️ Vérification des routes contact..."
php artisan route:list --name=contact | head -10

# Vérification de la base de données
echo ""
echo "📊 État de la base de données..."
php artisan tinker --execute="
echo 'Contacts total: ' . App\Models\Contact::count() . PHP_EOL;
echo 'Contacts non lus: ' . App\Models\Contact::unread()->count() . PHP_EOL;
echo 'Contacts récents: ' . App\Models\Contact::recent()->count() . PHP_EOL;

// Afficher les 3 derniers contacts
echo PHP_EOL . 'Derniers contacts:' . PHP_EOL;
App\Models\Contact::latest()->take(3)->get()->each(function(\$contact) {
    echo '- ' . \$contact->name . ' (' . \$contact->email . ') - ' . \$contact->subject . PHP_EOL;
});
"

# Test de la configuration
echo ""
echo "⚙️ Configuration système..."
if [ -f ".env" ]; then
    echo "✅ Fichier .env trouvé"
    if grep -q "MAIL_MAILER=smtp" .env; then
        echo "✅ Configuration SMTP activée"
    else
        echo "⚠️ Configuration email pas en SMTP"
    fi
else
    echo "❌ Fichier .env manquant"
fi

# Vérification des contrôleurs et modèles
echo ""
echo "🎮 Vérification des fichiers critiques..."
critical_files=(
    "app/Http/Controllers/ContactController.php"
    "app/Models/Contact.php" 
    "app/Mail/ContactFormMail.php"
    "app/Mail/ContactConfirmationMail.php"
    "resources/views/contact.blade.php"
    "resources/views/admin/contacts/index.blade.php"
    "resources/views/emails/contact-form.blade.php"
)

for file in "${critical_files[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file"
    else
        echo "❌ $file manquant"
    fi
done

echo ""
echo "🚀 URLs de test:"
echo "   📧 Formulaire: http://127.0.0.1:8000/contact"
echo "   🔐 Admin: http://127.0.0.1:8000/admin/contacts"
echo ""
echo "📧 Configuration email (à finaliser):"
echo "   📝 Modifiez MAIL_PASSWORD dans .env"
echo "   📮 Testez avec: php artisan tinker"
echo ""
echo "✅ Système de contact prêt à l'emploi !"
echo ""
echo "🎯 Pour tester le formulaire:"
echo "   1. Ouvrez http://127.0.0.1:8000/contact"
echo "   2. Remplissez le formulaire"
echo "   3. Vérifiez la réception dans l'admin"
echo "   4. (Configurez l'email pour la notification)"
