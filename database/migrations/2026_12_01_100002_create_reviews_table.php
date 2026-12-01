<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->text('body');
            $table->string('service_label')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('source')->default('Google');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Real reviews copied verbatim from the public Google Business Profile (Dec 2026).
        $now = now();
        $reviews = [
            ['Bozena Bardel', 'Great experience with Rynex Fix! Ragim repaired my refrigerator, and it’s now working properly again. He was professional, knowledgeable, and explained the repair clearly. I’m very happy with the service and would highly recommend Rynex Fix to anyone needing appliance repairs!', 'Refrigerator Repair'],
            ['Sharon Gilmore', 'RynexFix repaired my very noisy washing machine so it hums like new. They also replaced my garbage disposal, and yes it hums also. I am so impressed with the service. They delivered as promised with sincerity and professionalism. I highly recommend RynFix.', 'Washer & Garbage Disposal'],
            ['Vianey Zarate', 'Excellent service! Rhynix Fix repaired my refrigerator quickly and professionally. The technician clearly explained the problem, completed the repair properly, and made sure everything was working perfectly before leaving. He was honest, knowledgeable, and very respectful. My refrigerator is now working great. I highly recommend Rhynix Fix for reliable appliance repair!', 'Refrigerator Repair'],
            ['Рузигар Халилов', 'Fast, reliable, and professional service! My refrigerator broke down, and RynexFix Appliance Repair saved the day. The technician was friendly, knowledgeable, and fixed the problem quickly. Couldn\'t ask for better service. Will definitely call them again if needed!', 'Refrigerator Repair'],
            ['Cynthia Singsime-Salerno', 'Great service. Was early and very friendly tech.', null],
        ];
        foreach ($reviews as $i => [$name, $body, $label]) {
            DB::table('reviews')->insert([
                'author_name' => $name, 'body' => $body, 'service_label' => $label,
                'rating' => 5, 'source' => 'Google', 'sort_order' => $i, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
