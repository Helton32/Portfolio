<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'category',
        'url',
        'completion_date',
        'technologies'
    ];
    
    // Cast completion_date to Carbon instance
    protected $casts = [
        'completion_date' => 'date',
    ];
    
    // Accessor to get the full image URL
    public function getImageUrlAttribute()
    {
        if ($this->image_path && file_exists(public_path('images/portfolio/' . $this->image_path))) {
            return asset('images/portfolio/' . $this->image_path);
        }
        
        // Fallback à une image de placeholder en ligne si l'image locale n'existe pas
        return 'https://via.placeholder.com/400x250?text=Project+Image';
    }
    
    // Convert technologies string to array
    public function getTechnologiesArrayAttribute()
    {
        if (empty($this->technologies)) {
            return [];
        }
        return array_map('trim', explode(',', $this->technologies));
    }
    
    // Accessor for formatted completion date
    public function getFormattedCompletionDateAttribute()
    {
        return $this->completion_date ? $this->completion_date->format('F Y') : null;
    }
    
    // Accessor for short completion date
    public function getShortCompletionDateAttribute()
    {
        return $this->completion_date ? $this->completion_date->format('M Y') : null;
    }
}
