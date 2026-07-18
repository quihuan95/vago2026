<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abstract_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('abstract_id')->unique();
            $table->string('specialty', 16);
            $table->string('track_other')->nullable();
            $table->string('title');
            $table->text('authors');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country', 16);
            $table->string('institution')->nullable();
            $table->string('submission_type')->nullable();
            $table->string('presentation_type')->nullable();
            $table->string('file_path')->nullable();
            $table->string('form_language', 8)->default('en');
            $table->string('email_status')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abstract_submissions');
    }
};
