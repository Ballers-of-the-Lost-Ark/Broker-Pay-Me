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
        Schema::create('brokers', function (Blueprint $table) {
            $table->id();
            $table->string('legal_name')->nullable();
            $table->string('dba_name')->nullable();
            $table->integer('mc')->unique();
            $table->boolean('active')->default(true);
            $table->string('error_message')->nullable();
            $table->enum('type', ['broker', 'carrier', 'carrier/broker', 'freight forwarder', 'other'])->default('broker');
            $table->string('slug')->nullable()->unique();

            $table->string('business_address')->nullable();
            $table->string('business_tel_and_fax')->nullable();
            $table->string('mail_address')->nullable();
            $table->string('mail_tel_and_fax')->nullable();
            $table->boolean('undeliverable_mail')->default(false);
            $table->boolean('broker_authority_status_is_active')->default(true);
            $table->boolean('pending_cancellation')->default(false);

            $table->string('bonding_company')->nullable();
            $table->string('policy_number')->nullable();
            $table->integer('coverage_amount')->nullable();
            $table->date('effective_date')->nullable();
            $table->date('cancellation_date')->nullable();

            $table->string('attention')->nullable();
            $table->string('insurance_address')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brokers');
    }
};
