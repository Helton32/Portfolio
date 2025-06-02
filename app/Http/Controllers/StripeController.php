<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Afficher la page de paiement
     */
    public function index()
    {
        return view('stripe.checkout');
    }

    /**
     * Créer une session de paiement Stripe Checkout
     */
    public function createCheckoutSession(Request $request)
    {
        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => $request->input('product_name', 'Service de développement'),
                                'description' => $request->input('product_description', 'Développement web personnalisé'),
                            ],
                            'unit_amount' => $request->input('amount', 5000), // 50.00 EUR en centimes
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel'),
                'customer_email' => $request->input('email'),
                'billing_address_collection' => 'required',
                'shipping_address_collection' => [
                    'allowed_countries' => ['FR', 'BE', 'CH', 'CA', 'US'],
                ],
                'metadata' => [
                    'user_id' => auth()->id() ?? 'guest',
                    'service_type' => $request->input('service_type', 'web_development'),
                ],
            ]);

            return response()->json([
                'id' => $session->id,
                'url' => $session->url
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe Checkout Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Créer un PaymentIntent pour les paiements personnalisés
     */
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:50', // Minimum 0.50 EUR
            'currency' => 'string|in:eur,usd',
        ]);

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount,
                'currency' => $request->input('currency', 'eur'),
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
                'metadata' => [
                    'user_id' => auth()->id() ?? 'guest',
                    'service_type' => $request->input('service_type', 'consultation'),
                ],
            ]);

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe PaymentIntent Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Page de succès après paiement
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        
        try {
            if ($sessionId) {
                $session = Session::retrieve($sessionId);
                
                return view('stripe.success', [
                    'session' => $session,
                    'amount' => $session->amount_total / 100,
                    'currency' => strtoupper($session->currency),
                ]);
            }
            
            return view('stripe.success');
            
        } catch (\Exception $e) {
            Log::error('Stripe Success Error: ' . $e->getMessage());
            return view('stripe.success')->with('error', 'Erreur lors de la récupération des détails du paiement');
        }
    }

    /**
     * Page d'annulation
     */
    public function cancel()
    {
        return view('stripe.cancel');
    }

    /**
     * Webhook pour gérer les événements Stripe
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook.secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Invalid payload: ' . $e->getMessage());
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Invalid signature: ' . $e->getMessage());
            return response('Invalid signature', 400);
        }

        // Gérer les différents types d'événements
        switch ($event['type']) {
            case 'payment_intent.succeeded':
                $paymentIntent = $event['data']['object'];
                Log::info('PaymentIntent succeeded: ' . $paymentIntent['id']);
                // Ici vous pouvez ajouter votre logique métier
                $this->handleSuccessfulPayment($paymentIntent);
                break;

            case 'payment_intent.payment_failed':
                $paymentIntent = $event['data']['object'];
                Log::warning('PaymentIntent failed: ' . $paymentIntent['id']);
                $this->handleFailedPayment($paymentIntent);
                break;

            case 'checkout.session.completed':
                $session = $event['data']['object'];
                Log::info('Checkout session completed: ' . $session['id']);
                $this->handleCheckoutSessionCompleted($session);
                break;

            default:
                Log::info('Unhandled event type: ' . $event['type']);
        }

        return response('Webhook handled', 200);
    }

    /**
     * Gérer un paiement réussi
     */
    private function handleSuccessfulPayment($paymentIntent)
    {
        // Ajoutez ici votre logique métier
        // Par exemple : marquer une commande comme payée, envoyer un email, etc.
        Log::info('Processing successful payment', [
            'payment_intent_id' => $paymentIntent['id'],
            'amount' => $paymentIntent['amount'],
            'currency' => $paymentIntent['currency'],
            'metadata' => $paymentIntent['metadata'],
        ]);
    }

    /**
     * Gérer un paiement échoué
     */
    private function handleFailedPayment($paymentIntent)
    {
        // Ajoutez ici votre logique pour les paiements échoués
        Log::warning('Processing failed payment', [
            'payment_intent_id' => $paymentIntent['id'],
            'failure_reason' => $paymentIntent['last_payment_error']['message'] ?? 'Unknown',
        ]);
    }

    /**
     * Gérer une session checkout complétée
     */
    private function handleCheckoutSessionCompleted($session)
    {
        // Récupérer les détails de la session
        Log::info('Processing completed checkout session', [
            'session_id' => $session['id'],
            'payment_status' => $session['payment_status'],
            'amount_total' => $session['amount_total'],
            'metadata' => $session['metadata'],
        ]);
    }

    /**
     * Obtenir les détails d'un paiement
     */
    public function getPaymentDetails($paymentIntentId)
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            
            return response()->json([
                'status' => $paymentIntent->status,
                'amount' => $paymentIntent->amount,
                'currency' => $paymentIntent->currency,
                'created' => $paymentIntent->created,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }
}
