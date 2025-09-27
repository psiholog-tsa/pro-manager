<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ruleaza migratia pentru tabela Cabinets.
     */
    public function up(): void
    {
        Schema::create('cabinets', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('status')->default('active');
            // alte campuri necesare (ex: subscription_status, billing_id, etc.)
            $table->timestamps();
        });
    }

    /**
     * Anuleaza migratia.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabinets');
    }
};
