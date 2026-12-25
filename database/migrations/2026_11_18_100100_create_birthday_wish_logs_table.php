<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birthday_wish_logs', function (Blueprint $table) {
            $table->id();
            $table->string('person_type', 10);              // hr | user
            $table->unsignedBigInteger('person_id');
            $table->unsignedSmallInteger('wish_year');
            $table->date('birthday_date');
            $table->string('email_status', 10)->default('pending');     // pending | sent | failed | skipped
            $table->string('whatsapp_status', 10)->default('pending');
            $table->text('error_message')->nullable();
            $table->unsignedBigInteger('sent_by')->nullable();           // operator user id
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->unique(['person_type', 'person_id', 'wish_year'], 'bw_person_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_wish_logs');
    }
};
