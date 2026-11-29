<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Showcase data shown on the page. */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->json('showcase')->nullable()->after('screenshots');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('showcase');
        });
    }
};
