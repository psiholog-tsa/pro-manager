<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ruleaza migratia.
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cabinet_id'); // Scoping multitenancy

            $table->string('first_name');
            $table->string('last_name');

            $table->text('cnp')->nullable()->comment('CNP criptat'); // CNP (encrypted)
            $table->date('birth_date')->nullable();

            $table->string('id_series', 10)->nullable();
            $table->string('id_number', 10)->nullable();

            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();

            // Adresa
            $table->string('street')->nullable();
            $table->string('street_no', 20)->nullable();
            $table->string('locality')->nullable();
            $table->string('county')->nullable();

            // Administrativ optional
            $table->string('registry_no', 50)->nullable();
            $table->date('record_date')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexuri pentru performanta
            $table->index('cabinet_id');
            $table->index(['last_name']);
            $table->index(['phone']);
            $table->index(['email']);
        });
    }

    /**
     * Anuleaza migratia.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
