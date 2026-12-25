<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per "Create Resume Matching Request" (list page)
        Schema::create('resume_matching_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('software_category', 50)->nullable()->index();
            $table->string('name');                       // Job title / request name
            $table->string('jd_path');
            $table->string('jd_original_name')->nullable();
            $table->longText('jd_text')->nullable();
            $table->unsignedInteger('resume_count')->default(0);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        // One row per resume inside a request (result page cards)
        Schema::create('resume_matching_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id')->index();
            $table->string('resume_path');
            $table->string('resume_original_name')->nullable();
            $table->string('candidate_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->decimal('score', 5, 1)->nullable();
            $table->json('analysis')->nullable();          // matching / missing keywords per section
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_matching_results');
        Schema::dropIfExists('resume_matching_requests');
    }
};
