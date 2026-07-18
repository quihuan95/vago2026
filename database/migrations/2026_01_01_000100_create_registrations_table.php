<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('delegate_id')->unique();
            $table->string('category');
            $table->string('academic_title')->nullable();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country', 16);
            $table->string('institution')->nullable();
            $table->string('professional_title')->nullable();
            $table->string('form_language', 8)->default('en');
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('payment_required');
            $table->decimal('amount_usd', 10, 2)->default(0);
            $table->string('identity_path')->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->string('txn_ref')->nullable()->index();
            $table->string('email_status')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
