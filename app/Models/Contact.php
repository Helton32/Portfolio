<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'subject',
        'message',
        'status',
        'is_read',
        'read_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scopes pour faciliter les requêtes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays(7));
    }

    // Accessors
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d/m/Y à H:i');
    }

    public function getShortMessageAttribute()
    {
        return \Str::limit($this->message, 100);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status ?? 'nouveau') {
            'nouveau' => 'Nouveau',
            'en_cours' => 'En cours',
            'traite' => 'Traité',
            'ferme' => 'Fermé',
            default => ucfirst($this->status ?? 'nouveau')
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status ?? 'nouveau') {
            'nouveau' => 'bg-blue-100 text-blue-800',
            'en_cours' => 'bg-yellow-100 text-yellow-800', 
            'traite' => 'bg-green-100 text-green-800',
            'ferme' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    // Marquer comme lu
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => Carbon::now()
        ]);
    }

    // Changer le statut
    public function changeStatus($status)
    {
        $this->update(['status' => $status]);
    }
}
