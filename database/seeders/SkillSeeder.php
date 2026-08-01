<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run()
    {
        // Référentiel des compétences par catégorie
        $skillsData = [
            'Informatique & Développement' => ['Laravel', 'Vue.js', 'Python', 'Docker', 'Git'],
            'Langues Étrangères' => ['Anglais', 'Espagnol', 'Japonais', 'Allemand'],
            'Design & Graphisme' => ['Photoshop', 'Illustrator', 'Figma', 'UI/UX Design'],
            'Cuisine & Pâtisserie' => ['Boulangerie', 'Cuisine Italienne', 'Chocolaterie'],
            'Musique & Chant' => ['Guitare', 'Piano', 'Technique Vocale', 'Batterie'],
        ];

        foreach ($skillsData as $categoryName => $skills) {
            // Trouve la catégorie correspondante
            $category = Category::where('name', $categoryName)->first();

            if ($category) {
                foreach ($skills as $skillName) {
                    Skill::create([
                        'category_id' => $category->id,
                        'name' => $skillName
                    ]);
                }
            }
        }
    }
}
