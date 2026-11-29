<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaseStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'sections', 'seo_title', 'seo_description', 'seo_image',
    ];

    protected $casts = [
        'sections' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Returns only nav-visible sections for the sidebar.
     */
    public function navSections(): array
    {
        return collect($this->sections)
            ->filter(fn ($s) => ! empty($s['nav_label']))
            ->values()
            ->toArray();
    }
}
