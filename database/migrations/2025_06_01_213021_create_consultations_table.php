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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('stripe_session_id')->unique();
            $table->string('consultation_type'); // express, standard, premium
            $table->string('client_name');
            $table->string('client_email');
            $table->string('client_phone');
            $table->text('project_description');
            $table->datetime('scheduled_at');
            $table->integer('amount'); // en centimes
            $table->string('status')->default('paid'); // paid, completed, cancelled
            $table->boolean('whatsapp_contacted')->default(false);
            $table->datetime('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
