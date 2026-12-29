<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('home_screens', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title');
            $table->string('slug')->unique();
            $table->json('highlights')->nullable();
            $table->longText('welcome_text');
            $table->string('date_place');
            $table->text('subtitle')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_screens');
    }
};
