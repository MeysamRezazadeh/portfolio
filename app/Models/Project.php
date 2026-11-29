<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'tagline', 'description', 'type', 'role',
        'tech_stack', 'metrics', 'links', 'status', 'status_label',
        'status_color', 'featured', 'display_order', 'hero_image',
        'thumbnail', 'screenshots', 'showcase', 'started_at', 'ended_at', 'is_current',
    ];

    /** The layers of a product, in order. Used for the "what I owned" strip. */
    public const LAYERS = [
        'idea'         => 'Product discovery',
        'product'      => 'Product & UX',
        'apps'         => 'Mobile & web apps',
        'api'          => 'Backend & APIs',
        'architecture' => 'System design',
        'infra'        => 'DevOps & infrastructure',
        'monitoring'   => 'Monitoring & observability',
    ];

    protected $casts = [
        'tech_stack'    => 'array',
        'metrics'       => 'array',
        'screenshots'   => 'array',
        'showcase'      => 'array',
        'links'         => 'array',
        'featured'      => 'boolean',
        'is_current'    => 'boolean',
        'started_at'    => 'date',
        'ended_at'      => 'date',
    ];

    // Relationships

    public function caseStudy(): HasOne
    {
        return $this->hasOne(CaseStudy::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    // Scopes

    public function scopeFlagship($query)
    {
        return $query->where('type', 'flagship')->orderBy('display_order');
    }

    /** The card image, if the project has one. */
    public function cardImage(): ?string
    {
        return ($this->showcase['image'] ?? null) ?: null;
    }

    /** Projects that have showcase media and belong on the page. */

    public function scopeShowcased($query)
    {
        return $query->whereNotNull('showcase->summary')
            ->where('showcase->summary', '!=', '')
            ->orderBy('display_order');
    }

    public function scopeOther($query)
    {
        return $query->where('type', 'other')->orderBy('display_order');
    }

    // Helpers

    public function hasCaseStudy(): bool
    {
        return $this->caseStudy()->exists();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Returns the timeline string, e.g. "2023 - Present" or "2020 - 2022".
     */
    public function timelineLabel(): string
    {
        $start = $this->started_at?->format('Y') ?? '';
        $end   = $this->is_current ? 'Present' : ($this->ended_at?->format('Y') ?? '');

        return $start && $end ? "{$start} - {$end}" : $start;
    }
}
