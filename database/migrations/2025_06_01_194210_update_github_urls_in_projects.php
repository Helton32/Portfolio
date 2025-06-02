<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Project;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mettre à jour les URLs GitHub pour pointer vers Helton32
        $updates = [
            'CleanConnect Mobile App' => 'https://github.com/Helton32/CleanConnectApp',
            'SportApp - Fitness Tracker' => 'https://github.com/Helton32/Sport', 
            'ChatApp - Messagerie + Jeux' => 'https://github.com/Helton32/chatapp',
            'CleanConnect Backend API' => 'https://github.com/Helton32/cleanconnect-backend',
            'Sport API - Backend Fitness' => 'https://github.com/Helton32/sport-api',
            'Portfolio Laravel - Site Vitrine' => 'https://github.com/Helton32/Portfolio',
            'E-Shop Premium - Laravel' => 'https://github.com/Helton32/eshop-laravel',
            'TaskManager Enterprise' => 'https://github.com/Helton32/taskmanager-laravel',
            'MedicalApp API - Laravel' => 'https://github.com/Helton32/medical-api'
        ];

        foreach ($updates as $title => $url) {
            Project::where('title', $title)->update(['url' => $url]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remettre les anciennes URLs si nécessaire
        $rollback = [
            'CleanConnect Mobile App' => 'https://github.com/halick/cleanconnect-app',
            'SportApp - Fitness Tracker' => 'https://github.com/halick/sport-app', 
            'ChatApp - Messagerie + Jeux' => 'https://github.com/halick/chat-app',
            'CleanConnect Backend API' => 'https://github.com/halick/cleanconnect-backend',
            'Sport API - Backend Fitness' => 'https://github.com/halick/sport-api',
            'Portfolio Laravel - Site Vitrine' => 'https://github.com/halick/portfolio-laravel',
            'E-Shop Premium - Laravel' => 'https://github.com/halick/eshop-laravel',
            'TaskManager Enterprise' => 'https://github.com/halick/taskmanager-laravel',
            'MedicalApp API - Laravel' => 'https://github.com/halick/medical-api'
        ];

        foreach ($rollback as $title => $url) {
            Project::where('title', $title)->update(['url' => $url]);
        }
    }
};
