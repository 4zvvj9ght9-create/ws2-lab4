<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offre_emploi_id')->constrained('offre_emplois')->cascadeOnDelete();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->text('message')->nullable();
            // Chemin de stockage qui n'est pas gerer par Laravel
            $table->string('cv_path')->nullable();
            // Traçabilité du fichier
            $table->string('cv_nom_original')->nullable();
            $table->string('cv_mime')->nullable();
            $table->unsignedInteger('cv_taille')->nullable(); // en octets
            $table->string('statut')->default('nouvelle');   // nouvelle | vue | retenue | rejetée
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
