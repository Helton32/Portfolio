<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Project;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Vérifier s'il y a des projets avec des dates au format string
        $projects = Project::whereNotNull('completion_date')->get();
        
        foreach ($projects as $project) {
            // Si la date est au format string, la convertir
            if (is_string($project->completion_date)) {
                try {
                    $carbonDate = Carbon::parse($project->completion_date);
                    $project->update(['completion_date' => $carbonDate->format('Y-m-d')]);
                } catch (Exception $e) {
                    // En cas d'erreur, conserver la date originale
                    continue;
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rien à faire pour le rollback
    }
};
