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
        Schema::create('search_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullOnDelete();
            $table->foreignId('broker_id')->nullOnDelete();
            
            $table->timestamps();
        });

        // Schema::table('search_logs', function (Blueprint $table) {
        //     $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        //     $table->foreign('broker_id')->references('id')->on('brokers')->nullOnDelete();
        // });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('search_logs');
    }
};
