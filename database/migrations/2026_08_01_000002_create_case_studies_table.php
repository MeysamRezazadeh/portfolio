<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // Each case study is a structured document stored as JSON.
            // The renderer iterates $sections and dispatches per section.type.
            // See: resources/views/components/case-study/section-renderer.blade.php
            $table->json('sections');          // [{id, anchor, nav_label, type, ...}]

            // SEO overrides (fall back to project fields if null)
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('seo_image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
