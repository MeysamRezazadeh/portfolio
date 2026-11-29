<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('tagline');
            $table->text('description');
            $table->string('type')->default('flagship'); // flagship | other
            $table->string('role');
            $table->json('tech_stack')->nullable();          // ["Laravel","Flutter",...]
            $table->json('metrics')->nullable();             // [{"value":"1,000+","label":"users"}]
            $table->json('links')->nullable();               // {"live":"...","github":"..."}
            $table->string('status')->default('live');       // live | archived | in-progress
            $table->string('status_label')->default('Live'); // displayed in pill
            $table->string('status_color')->default('green');// green | blue | amber
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->string('hero_image')->nullable();        // path relative to storage/app/public
            $table->string('thumbnail')->nullable();
            $table->json('screenshots')->nullable();
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
