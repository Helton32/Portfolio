<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ConsultationController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Afficher la page de réservation de consultation
     */
    public function index()
    {
        $consultationTypes = [
            [
                'id' => 'express',
                'name' => 'Consultation Express',
                'duration' => '15 min',
                'price' => 2500, // 25€
                'description' => 'Questions rapides, conseil technique, orientation projet',
                'icon' => '⚡',
                'color' => 'from-yellow-500 to-orange-500',
                'features' => [
                    'Réponse immédiate via WhatsApp',
                    'Conseil technique rapide',
                    'Orientation sur votre projet',
                    'Estimation de faisabilité'
                ]
            ],
            [
                'id' => 'standard',
                'name' => 'Consultation Standard',
                'duration' => '30 min',
                'price' => 5000, // 50€
                'description' => 'Analyse complète de projet, architecture technique, devis détaillé',
                'icon' => '🎯',
                'color' => 'from-blue-500 to-indigo-600',
                'features' => [
                    'Appel vidéo WhatsApp 30min',
                    'Analyse technique approfondie',
                    'Devis détaillé fourni',
                    'Plan de développement',
                    'Recommandations technologiques'
                ],
                'popular' => true
            ],
            [
                'id' => 'premium',
                'name' => 'Consultation Premium',
                'duration' => '60 min',
                'price' => 9000, // 90€
                'description' => 'Audit complet, architecture système, formation, support avancé',
                'icon' => '👑',
                'color' => 'from-purple-500 to-pink-600',
                'features' => [
                    'Appel vidéo WhatsApp 1h',
                    'Audit complet de votre projet',
                    'Formation sur les technologies',
                    'Documentation personnalisée',
                    'Support 7 jours post-consultation',
                    'Révision de code (si applicable)'
                ]
            ]
        ];

        // Créneaux disponibles (à adapter selon vos disponibilités)
        $availableSlots = $this->getAvailableSlots();

        return view('consultations.index', compact('consultationTypes', 'availableSlots'));
    }

    /**
     * Créer une session de paiement pour consultation
     */
    public function createConsultationSession(Request $request)
    {
        $request->validate([
            'consultation_type' => 'required|in:express,standard,premium',
            'selected_slot' => 'required',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email',
            'client_phone' => 'required|string',
            'project_description' => 'required|string|max:1000',
        ]);

        $consultationTypes = [
            'express' => ['name' => 'Consultation Express (15min)', 'price' => 2500],
            'standard' => ['name' => 'Consultation Standard (30min)', 'price' => 5000],
            'premium' => ['name' => 'Consultation Premium (60min)', 'price' => 9000],
        ];

        $consultation = $consultationTypes[$request->consultation_type];

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => $consultation['name'],
                                'description' => 'Consultation vidéo WhatsApp avec Halick - Développeur Full Stack',
                                'images' => ['https://yalink.great-site.net/assets/consultation-image.jpg'], // Ajoutez une image
                            ],
                            'unit_amount' => $consultation['price'],
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('consultations.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('consultations.cancel'),
                'customer_email' => $request->client_email,
                'metadata' => [
                    'consultation_type' => $request->consultation_type,
                    'selected_slot' => $request->selected_slot,
                    'client_name' => $request->client_name,
                    'client_phone' => $request->client_phone,
                    'project_description' => $request->project_description,
                ],
            ]);

            return response()->json([
                'id' => $session->id,
                'url' => $session->url
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe Consultation Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Page de succès après paiement de consultation
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        
        try {
            if ($sessionId) {
                $session = Session::retrieve($sessionId);
                
                // Créer le lien WhatsApp personnalisé
                $whatsappMessage = $this->generateWhatsAppMessage($session);
                $whatsappLink = "https://wa.me/33748662887?" . http_build_query(['text' => $whatsappMessage]);
                
                return view('consultations.success', [
                    'session' => $session,
                    'whatsappLink' => $whatsappLink,
                    'amount' => $session->amount_total / 100,
                    'currency' => strtoupper($session->currency),
                ]);
            }
            
            return view('consultations.success');
            
        } catch (\Exception $e) {
            Log::error('Consultation Success Error: ' . $e->getMessage());
            return view('consultations.success')->with('error', 'Erreur lors de la récupération des détails');
        }
    }

    /**
     * Page d'annulation
     */
    public function cancel()
    {
        return view('consultations.cancel');
    }

    /**
     * Générer le message WhatsApp personnalisé
     */
    private function generateWhatsAppMessage($session)
    {
        $metadata = $session->metadata;
        $consultationType = $metadata->consultation_type ?? 'standard';
        $clientName = $metadata->client_name ?? 'Client';
        $selectedSlot = $metadata->selected_slot ?? 'À définir';
        
        $consultationNames = [
            'express' => 'Consultation Express (15min)',
            'standard' => 'Consultation Standard (30min)', 
            'premium' => 'Consultation Premium (60min)',
        ];

        return "Bonjour Halick ! 👋\n\n" .
               "Je viens de réserver et payer une {$consultationNames[$consultationType]}.\n\n" .
               "📋 Détails de ma réservation :\n" .
               "• Nom : {$clientName}\n" .
               "• Type : {$consultationNames[$consultationType]}\n" .
               "• Créneau souhaité : {$selectedSlot}\n" .
               "• ID de paiement : {$session->id}\n\n" .
               "💬 Je suis prêt(e) pour notre consultation vidéo WhatsApp !\n\n" .
               "Merci ! 🚀";
    }

    /**
     * Obtenir les créneaux disponibles
     */
    private function getAvailableSlots()
    {
        $slots = [];
        $now = Carbon::now();
        
        // Générer les créneaux pour les 14 prochains jours
        for ($i = 1; $i <= 14; $i++) {
            $date = $now->copy()->addDays($i);
            
            // Éviter les weekends (optionnel)
            if ($date->isWeekend()) {
                continue;
            }
            
            // Créneaux de 9h à 18h
            $daySlots = [];
            for ($hour = 9; $hour <= 17; $hour++) {
                $slotTime = $date->copy()->setTime($hour, 0);
                $daySlots[] = [
                    'time' => $slotTime->format('H:i'),
                    'value' => $slotTime->format('Y-m-d H:i'),
                    'label' => $slotTime->format('H:i')
                ];
            }
            
            $slots[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->isoFormat('dddd D MMMM'),
                'slots' => $daySlots
            ];
        }
        
        return $slots;
    }

    /**
     * API pour obtenir les créneaux d'une date
     */
    public function getSlotsByDate(Request $request)
    {
        $date = Carbon::parse($request->date);
        $slots = [];
        
        // Générer les créneaux de 9h à 18h
        for ($hour = 9; $hour <= 17; $hour++) {
            $slotTime = $date->copy()->setTime($hour, 0);
            $slots[] = [
                'time' => $slotTime->format('H:i'),
                'value' => $slotTime->format('Y-m-d H:i'),
                'label' => $slotTime->format('H:i'),
                'available' => true // À adapter selon vos réservations existantes
            ];
        }
        
        return response()->json($slots);
    }

    /**
     * Dashboard admin des consultations
     */
    public function admin()
    {
        $consultations = \App\Models\Consultation::orderBy('scheduled_at', 'desc')->paginate(10);
        $upcomingCount = \App\Models\Consultation::upcoming()->count();
        $todayCount = \App\Models\Consultation::today()->count();
        $totalRevenue = \App\Models\Consultation::where('status', 'completed')->sum('amount');
        
        return view('admin.consultations', compact('consultations', 'upcomingCount', 'todayCount', 'totalRevenue'));
    }

    /**
     * Marquer une consultation comme terminée
     */
    public function markComplete(\App\Models\Consultation $consultation)
    {
        $consultation->markAsCompleted();
        
        return redirect()->back()->with('success', 'Consultation marquée comme terminée');
    }

    /**
     * Marquer une consultation comme contactée
     */
    public function markContacted(\App\Models\Consultation $consultation)
    {
        $consultation->markAsContacted();
        
        return redirect()->back()->with('success', 'Consultation marquée comme contactée');
    }
}
