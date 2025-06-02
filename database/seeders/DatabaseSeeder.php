<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appeler AdminUserSeeder pour créer l'utilisateur admin
        $this->call(AdminUserSeeder::class);
        
        // Ajouter les projets (apps mobiles et sites Laravel)
        $this->call(ProjectSeeder::class);
        
        // Vous pouvez également conserver cette partie si vous voulez un utilisateur de test supplémentaire
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
