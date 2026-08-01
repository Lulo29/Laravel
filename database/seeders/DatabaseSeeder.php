<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Initialisation des données de base fixes
        $this->call(AdminSeeder::class);
        $this->call([
            CategorySeeder::class,
            SkillSeeder::class,
        ]);

        // 2. Génération dynamique de 10 utilisateurs de test avec des compétences
        \App\Models\User::factory(10)->create()->each(function ($user) {
            // Sélectionne entre 1 et 3 compétences aléatoires issues du SkillSeeder
            $skills = \App\Models\Skill::inRandomOrder()->take(rand(1, 3))->get();
            
            foreach ($skills as $skill) {
                \App\Models\OfferedSkill::create([
                    'user_id' => $user->id,
                    'skill_id' => $skill->id,
                    'description' => 'Je peux vous aider à progresser sur cette compétence.'
                ]);
            }
        });
    }

}
