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
        Schema::table('cabinets', function (Blueprint $table) {
            // Informații despre emitent (snapshot pentru documente)
            $table->string('issuer_name')->nullable()->after('status');
            $table->text('issuer_address')->nullable()->after('issuer_name');
            $table->string('issuer_email')->nullable()->after('issuer_address');
            $table->string('issuer_phone')->nullable()->after('issuer_email');
            $table->string('issuer_tax_id')->nullable()->after('issuer_phone');
            $table->string('issuer_reg_code')->nullable()->after('issuer_tax_id');
            $table->string('issuer_iban')->nullable()->after('issuer_reg_code');
            $table->string('issuer_bank')->nullable()->after('issuer_iban');
            
            // Setări documente
            $table->string('default_aviz_series')->nullable()->after('issuer_bank');
            $table->string('default_stamp_series')->nullable()->after('default_aviz_series');
            
            // Fișiere
            $table->string('logo_path')->nullable()->after('default_stamp_series');
            $table->string('signature_path')->nullable()->after('logo_path');
            $table->string('seal_path')->nullable()->after('signature_path');
            
            // Adaugă soft deletes dacă nu există
            if (!Schema::hasColumn('cabinets', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cabinets', function (Blueprint $table) {
            $table->dropColumn([
                'issuer_name',
                'issuer_address',
                'issuer_email',
                'issuer_phone',
                'issuer_tax_id',
                'issuer_reg_code',
                'issuer_iban',
                'issuer_bank',
                'default_aviz_series',
                'default_stamp_series',
                'logo_path',
                'signature_path',
                'seal_path',
            ]);
        });
    }
};
