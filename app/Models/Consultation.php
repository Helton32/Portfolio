<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'stripe_session_id',
        'consultation_type',
        'client_name',
        'client_email',
        'client_phone',
        'project_description',
        'scheduled_at',
        'amount',
        'status',
        'whatsapp_contacted',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'whatsapp_contacted' => 'boolean',
        'amount' => 'integer',
    ];

    /**
     * Scopes
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
                    ->where('status', 'paid');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', today());
    }

    /**
     * Accesseurs
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount / 100, 2) . ' €';
    }

    public function getConsultationTypeNameAttribute(): string
    {
        $types = [
            'express' => 'Consultation Express (15min)',
            'standard' => 'Consultation Standard (30min)',
            'premium' => 'Consultation Premium (60min)',
        ];

        return $types[$this->consultation_type] ?? $this->consultation_type;
    }

    public function getScheduledAtFormattedAttribute(): string
    {
        return $this->scheduled_at->isoFormat('dddd D MMMM YYYY [à] HH:mm');
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'paid' => 'Payé - En attente',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        $colors = [
            'paid' => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',
        ];

        return $colors[$this->status] ?? 'gray';
    }

    /**
     * Méthodes
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function markAsContacted(): void
    {
        $this->update(['whatsapp_contacted' => true]);
    }

    public function isExpired(): bool
    {
        return $this->scheduled_at->isPast() && $this->status !== 'completed';
    }

    public function canBeCompleted(): bool
    {
        return $this->status === 'paid' && $this->scheduled_at->isPast();
    }

    /**
     * Générer le lien WhatsApp
     */
    public function getWhatsappLinkAttribute(): string
    {
        $message = "Bonjour {$this->client_name} ! 👋\n\n" .
                  "C'est Halick, nous avons rendez-vous pour une {$this->consultation_type_name}.\n\n" .
                  "📅 Programmé le : {$this->scheduled_at_formatted}\n" .
                  "💰 Montant payé : {$this->formatted_amount}\n\n" .
                  "Je suis prêt pour notre consultation vidéo WhatsApp ! 🚀\n\n" .
                  "Merci de confirmer votre disponibilité.";

        return "https://wa.me/{$this->client_phone}?" . http_build_query(['text' => $message]);
    }
}
