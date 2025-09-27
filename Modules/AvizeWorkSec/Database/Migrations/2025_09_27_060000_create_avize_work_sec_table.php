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
        Schema::create('avize_work_sec', function (Blueprint $table) {
            $table->id(); // idavizpmo
            $table->unsignedBigInteger('cabinet_id');
            $table->unsignedBigInteger('client_id')->nullable(); // idclient
            $table->unsignedBigInteger('created_by')->nullable(); // idpsiholog
            $table->integer('nrcrt')->nullable(); // nr crt
            $table->string('nraviz', 50)->nullable(); // număr aviz
            $table->string('nrcontr', 50)->nullable(); // număr contract
            $table->date('dataaviz')->nullable(); // data aviz
            $table->date('datacontract')->nullable(); // data contract
            $table->text('invederea')->nullable(); // învederea
            $table->string('apt_inapt', 10)->nullable(); // apt/inapt
            $table->text('alteconcluzii')->nullable(); // alte concluzii
            $table->text('concluziiapt')->nullable(); // concluzii apt
            $table->text('concluziiinapt')->nullable(); // concluzii inapt
            $table->text('concluziialte')->nullable(); // concluzii alte
            $table->text('observatii')->nullable(); // observații
            $table->text('recomandari')->nullable(); // recomandări
            $table->string('timbre', 50)->nullable(); // timbre
            $table->string('specialitatea', 100)->nullable(); // specialitatea
            $table->text('obiectul_contractului')->nullable(); // obiectul contractului
            $table->text('nota')->nullable(); // nota
            $table->string('durata_contractului', 100)->nullable(); // durata contractului
            $table->binary('semnatura')->nullable(); // semnătura (blob)
            $table->decimal('pret_per_sedinta', 10, 2)->nullable(); // preț per ședință
            $table->integer('numar_sedinte')->nullable(); // număr ședințe
            $table->text('clauze_suplimentare')->nullable(); // clauze suplimentare
            
            $table->timestamps();
            
            // Indexuri
            $table->index(['cabinet_id', 'created_at']);
            $table->index(['client_id']);
            $table->index(['nraviz']);
            
            // Foreign keys
            $table->foreign('cabinet_id')->references('id')->on('cabinets')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avize_work_sec');
    }
};
