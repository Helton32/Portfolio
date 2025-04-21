<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        return explode(',', $this->technologies);
    }
}
