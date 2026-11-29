<?php

namespace App\Http\Controllers;

use App\Models\Project;

class HomeController extends Controller
{
    /** Ownership labels shown on every project. */
    public const KINDS = [
        'own'       => 'Own product',
        'job'       => 'Job',
        'freelance' => 'Freelance',
        'contract'  => 'Ongoing contract',
        'study'     => 'Graduation project',
        'side'      => 'Side project',
        'oss'       => 'Open source',
        'hardware'  => 'Hardware, sold',
    ];

    public function index()
    {
        $projects = Project::showcased()->get();

        return view('pages.home', [
            'projects'   => $projects,
            'featured'   => $projects->filter(fn ($p) => ($p->showcase['tier'] ?? 'featured') === 'featured')->values(),
            'cards'      => $projects->filter(fn ($p) => ($p->showcase['tier'] ?? 'featured') === 'card')->values(),
            'experience' => config('portfolio.experience', []),
            'education'  => config('portfolio.education', []),
            'quotes'     => config('portfolio.quotes', []),
            'journey'    => config('portfolio.journey', []),
        ]);
    }

    /** "Own product", "Job at Hosh Afzar Tose'e Elm", ... */
    public static function kindLabel(array $showcase): string
    {
        $label = self::KINDS[$showcase['kind'] ?? ''] ?? '';

        return ! empty($showcase['org']) && ($showcase['kind'] ?? '') === 'job' ? $label.' at '.$showcase['org'] : $label;
    }
}
