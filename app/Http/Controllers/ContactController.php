<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;
use App\Mail\ContactConfirmationMail;

class ContactController extends Controller
{
    /**
     * Affiche le formulaire de contact
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Traite la soumission du formulaire de contact
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez saisir un email valide.',
            'subject.required' => 'Le sujet est obligatoire.',
            'message.required' => 'Le message est obligatoire.',
            'message.min' => 'Le message doit contenir au moins 10 caractères.',
        ]);

        // Créer le contact en base de données
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            // Envoyer l'email de notification à l'admin
            Mail::to('mekde@hotmail.fr')->send(new ContactFormMail($contact));
            
            // Envoyer l'email de confirmation à l'utilisateur
            Mail::to($contact->email)->send(new ContactConfirmationMail($contact));
            
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas faire échouer la demande
            \Log::error('Erreur envoi email contact: ' . $e->getMessage());
        }

        return redirect()->route('contact')->with('success', 
            'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
    }

    /**
     * Interface d'administration des contacts (auth requise)
     */
    public function admin()
    {
        $contacts = Contact::latest()->paginate(20);
        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::unread()->count(),
            'recent' => Contact::recent()->count(),
            'nouveau' => Contact::byStatus('nouveau')->count(),
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    /**
     * Afficher un contact spécifique
     */
    public function show(Contact $contact)
    {
        // Marquer comme lu si pas encore lu
        if (!$contact->is_read) {
            $contact->markAsRead();
        }

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Changer le statut d'un contact
     */
    public function updateStatus(Request $request, Contact $contact)
    {
        $request->validate([
            'status' => 'required|in:nouveau,en_cours,traite,ferme'
        ]);

        $contact->changeStatus($request->status);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Supprimer un contact
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts')->with('success', 'Contact supprimé avec succès.');
    }

    /**
     * Marquer plusieurs contacts comme lus
     */
    public function markAsRead(Request $request)
    {
        $contactIds = $request->contact_ids;
        
        if ($contactIds && is_array($contactIds)) {
            Contact::whereIn('id', $contactIds)->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Contacts marqués comme lus.');
    }
}
