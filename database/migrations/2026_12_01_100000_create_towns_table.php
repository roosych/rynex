<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('towns', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // "Arlington Heights"
            $table->string('slug')->unique();                // "arlington-heights" → /appliance-repair-arlington-heights
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->longText('content')->nullable();         // unique local copy (HTML)
            $table->longText('recent_jobs')->nullable();     // real jobs only; empty → TODO block for admins
            $table->longText('reviews')->nullable();         // real reviews only; empty → TODO block for admins
            $table->string('nearby')->nullable();            // comma-separated town names
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('towns');
    }
};
