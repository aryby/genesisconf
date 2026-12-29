<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * option	language	what you submit	publication	fee
     */
    public function up(): void
    {
        Schema::create('participation_options', function (Blueprint $table) {
            $table->id();
            $table->string('option')->nullable();
            $table->string('generaltitle')->nullable();
            $table->string('language')->nullable();
            $table->string('submitype')->nullable();
            $table->string('notes')->nullable();
            $table->string('publication')->nullable();
            $table->string('fee')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participation_options');
    }
};
