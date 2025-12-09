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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('code_ge')->nullable();
            $table->string('email')->unique();
            $table->string('password');
 
            // Clé étrangère vers rôle
            $table->foreignId('role_id')
                  ->constrained('roles')
                  ->cascadeOnDelete();

            // Clé étrangère vers manager
            $table->foreignId('manager_id')
                  ->nullable()
                  ->constrained('utilisateurs')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
