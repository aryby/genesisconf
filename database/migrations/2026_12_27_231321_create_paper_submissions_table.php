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
        Schema::create('paper_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('paper_id')->nullable()->unique();
            $table->string('participant_category', 40);
            $table->string('submission_type', 60);
            $table->string('language', 10);
            $table->string('track');
            $table->string('title', 200);
            $table->text('abstract');
            $table->json('keywords');
            $table->text('ai_usage')->nullable();
            $table->string('manuscript_path')->nullable();
            $table->string('source_file_path')->nullable();
            $table->string('status')->default('under_review')->index();
            $table->boolean('originality_confirmed');
            $table->boolean('anonymized_confirmed');
            $table->boolean('similarity_check_confirmed');
            $table->boolean('presentation_confirmed');
            $table->boolean('privacy_confirmed');
            $table->timestamp('submitted_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paper_submissions');
    }
};
