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
        Schema::create('formulaires', function (Blueprint $table) {
            $table->id();
    
            $table->date('date');
            $table->string('ordonnateur');
            $table->integer('code_ge');
            $table->string('nom_prenoms');
            $table->integer('indice');
            $table->double('montant');
            $table->text('descriptif')->nullable();
            $table->string('statut');
            $table->string('type_credit');
            $table->double('duree');
            $table->integer('taux');
            $table->double('probabilite_realisation');
            $table->double('probabilite_probable');
            $table->string('sort_operation');

            // L'utilisateur ayant soumis le formulaire
            $table->foreignId('utilisateur_id')
                  ->constrained('utilisateurs')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulaires');
    }
};
