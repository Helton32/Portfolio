# Intégration Stripe - Guide d'utilisation

## Configuration requise

### 1. Obtenir les clés Stripe

1. Créez un compte sur [Stripe](https://stripe.com)
2. Accédez à votre dashboard Stripe
3. Allez dans **Développeurs > Clés API**
4. Copiez vos clés de test :
   - Clé publique (commence par `pk_test_`)
   - Clé secrète (commence par `sk_test_`)

### 2. Configuration des variables d'environnement

Modifiez votre fichier `.env` avec vos vraies clés Stripe :

```env
# Stripe Configuration
STRIPE_KEY=pk_test_votre_vraie_cle_publique_stripe
STRIPE_SECRET=sk_test_votre_vraie_cle_secrete_stripe
STRIPE_WEBHOOK_SECRET=whsec_votre_webhook_secret
```

### 3. Configuration du Webhook

1. Dans votre dashboard Stripe, allez dans **Développeurs > Webhooks**
2. Cliquez sur **Ajouter un endpoint**
3. URL de l'endpoint : `https://votre-domaine.com/stripe/webhook`
4. Sélectionnez les événements :
   - `payment_intent.succeeded`
   - `payment_intent.payment_failed`
   - `checkout.session.completed`
5. Copiez le secret de signature et ajoutez-le à votre `.env`

## Utilisation

### Pages disponibles

- **Page de paiement** : `/payment`
- **Succès** : `/payment/success`
- **Annulation** : `/payment/cancel`

### Types de paiement

1. **Stripe Checkout** : Redirection vers une page de paiement Stripe sécurisée
2. **Paiement intégré** : Formulaire de carte bancaire directement sur votre site

### Services prédéfinis

- Consultation : 50€
- Site Web : 1,500€
- Application Mobile : 3,000€
- Montant personnalisé

## Fonctionnalités

### Sécurité
- Paiements sécurisés par Stripe
- Validation CSRF désactivée uniquement pour le webhook
- Gestion des erreurs et logs détaillés

### Suivi des transactions
- Table `transactions` pour stocker l'historique
- Statuts : pending, succeeded, failed, canceled
- Métadonnées personnalisées

### Webhooks
- Gestion automatique des événements Stripe
- Mise à jour du statut des transactions
- Logs détaillés des événements

## Tests

### Mode test
- Utilisez les clés de test Stripe
- Numéros de carte de test :
  - Succès : `4242 4242 4242 4242`
  - Échec : `4000 0000 0000 0002`
  - 3D Secure : `4000 0027 6000 3184`

### Validation
1. Testez un paiement réussi
2. Testez un paiement échoué
3. Vérifiez que les webhooks fonctionnent
4. Contrôlez les logs dans `storage/logs/laravel.log`

## Personnalisation

### Ajouter de nouveaux services
Modifiez la vue `resources/views/stripe/checkout.blade.php` :

```html
<option value="nouveau_service" data-price="10000">Nouveau Service (100€)</option>
```

### Modifier les devises
Par défaut en EUR, modifiable dans le contrôleur `StripeController` :

```php
'currency' => 'usd', // ou 'gbp', 'cad', etc.
```

### Personnaliser les métadonnées
Ajoutez des informations personnalisées :

```php
'metadata' => [
    'user_id' => auth()->id(),
    'service_type' => $request->input('service_type'),
    'custom_field' => 'valeur_personnalisée',
],
```

## Troubleshooting

### Erreurs communes

1. **Clé API invalide** : Vérifiez vos clés dans `.env`
2. **Webhook non reçu** : Vérifiez l'URL et le secret
3. **Paiement refusé** : Utilisez les cartes de test Stripe

### Logs
Consultez les logs dans `storage/logs/laravel.log` pour déboguer.

### Support
- [Documentation Stripe](https://stripe.com/docs)
- [Cartes de test Stripe](https://stripe.com/docs/testing)

## Production

### Liste de contrôle
- [ ] Remplacer les clés de test par les clés de production
- [ ] Configurer le webhook avec l'URL de production
- [ ] Tester les paiements en mode live
- [ ] Activer la capture automatique des paiements
- [ ] Configurer les notifications par email

### Sécurité supplémentaire
- Utilisez HTTPS en production
- Configurez des limites de taux
- Surveillez les transactions suspectes
- Implémentez la validation 3D Secure si nécessaire
