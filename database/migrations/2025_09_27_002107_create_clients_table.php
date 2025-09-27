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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabinet_id')->constrained('cabinets')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->text('cnp')->nullable(); // Criptat
            $table->date('birth_date')->nullable();
            $table->string('id_series', 10)->nullable();
            $table->string('id_number', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('street')->nullable();
            $table->string('street_no', 10)->nullable();
            $table->string('locality')->nullable();
            $table->string('county')->nullable();
            $table->string('registry_no', 50)->nullable();
            $table->date('record_date')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
            
            // Indexuri pentru performanță
            $table->index(['cabinet_id', 'last_name']);
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
