<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Programming Languages
            ['name' => 'PHP',    'category' => 'languages', 'display_order' => 1],
            ['name' => 'Python', 'category' => 'languages', 'display_order' => 2],

            // Backend
            ['name' => 'Laravel',        'category' => 'backend', 'display_order' => 1],
            ['name' => 'REST APIs',      'category' => 'backend', 'display_order' => 2],
            ['name' => 'Eloquent ORM',   'category' => 'backend', 'display_order' => 3],
            ['name' => 'Queues & Jobs',  'category' => 'backend', 'display_order' => 4],
            ['name' => 'Laravel Horizon','category' => 'backend', 'display_order' => 5],
            ['name' => 'Laravel Reverb', 'category' => 'backend', 'display_order' => 6],

            // Apps
            ['name' => 'Flutter',  'category' => 'apps', 'display_order' => 1],
            ['name' => 'Dart',     'category' => 'apps', 'display_order' => 2],
            ['name' => 'Riverpod', 'category' => 'apps', 'display_order' => 3],

            // Data & Cache
            ['name' => 'PostgreSQL', 'category' => 'data & cache', 'display_order' => 1],
            ['name' => 'MariaDB',    'category' => 'data & cache', 'display_order' => 2],
            ['name' => 'MySQL',      'category' => 'data & cache', 'display_order' => 3],
            ['name' => 'Redis',      'category' => 'data & cache', 'display_order' => 4],

            // DevOps & Tools
            ['name' => 'Docker',         'category' => 'devops & tools', 'display_order' => 1],
            ['name' => 'Linux',          'category' => 'devops & tools', 'display_order' => 2],
            ['name' => 'Nginx',          'category' => 'devops & tools', 'display_order' => 3],
            ['name' => 'GitHub Actions', 'category' => 'devops & tools', 'display_order' => 4],
            ['name' => 'CI/CD',          'category' => 'devops & tools', 'display_order' => 5],

            // Human Languages
            ['name' => 'English (Fluent, C1)',   'category' => 'language', 'display_order' => 1],
            ['name' => 'Spanish (Basic, A2)',    'category' => 'language', 'display_order' => 2],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }

        // Remove languages that are no longer listed.
        Skill::where('category', 'language')
            ->whereNotIn('name', collect($skills)->where('category', 'language')->pluck('name'))
            ->delete();
    }
}