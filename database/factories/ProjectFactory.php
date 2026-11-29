<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'slug'          => $this->faker->unique()->slug(2),
            'title'         => $this->faker->words(2, true),
            'tagline'       => $this->faker->sentence(),
            'description'   => $this->faker->paragraph(),
            'type'          => 'flagship',
            'role'          => 'Full-Stack Engineer',
            'tech_stack'    => ['Laravel', 'Flutter'],
            'metrics'       => [],
            'links'         => [],
            'status'        => 'live',
            'status_label'  => 'Live',
            'status_color'  => 'green',
            'featured'      => false,
            'display_order' => 0,
            'started_at'    => now()->subYear(),
            'is_current'    => true,
        ];
    }
}
