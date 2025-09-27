<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ASIGURĂ-TE că numele clasei este exact acesta:
return new class extends Migration
{
    /**
     * Ruleaza migratia pentru a lega utilizatorii de un cabinet.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Adauga cabinet_id si il leaga de tabela cabinets
            // NOTĂ: Dacă coloana 'cabinet_id' există deja, va trebui să o ștergi manual din baza de date
            // sau să adaugi o verificare 'if (!Schema::hasColumn())'
            $table->foreignId('cabinet_id')->nullable()->after('id')->constrained('cabinets');
        });
    }

    /**
     * Anuleaza migratia.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cabinet_id']);
            $table->dropColumn('cabinet_id');
        });
    }
};
