<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_bases', function (Blueprint $table) {
            $table->id();
            // source_type: bio | project | experience | skill | education | contact | availability
            $table->string('source_type');
            $table->unsignedBigInteger('source_id')->nullable(); // FK to projects/experiences/etc.
            $table->string('title');
            $table->text('content');  // The chunk of text the AI can use as context
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            // embedding column reserved for future pgvector upgrade
            // $table->vector('embedding', 1536)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_bases');
    }
};
