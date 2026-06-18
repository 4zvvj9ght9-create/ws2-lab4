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
        Schema::create('offre_emplois', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('entreprise');
            $table->string('ville')->nullable();
            $table->string('salaire')->nullable();
            $table->text('description')->nullable();
            $table->string('type_emploi')->nullable();       // ex. Temps plein, Temps partiel, Contrat
            $table->text('responsabilites')->nullable();     // liste des responsabilités du poste
            $table->text('exigences')->nullable();           // diplômes, expériences, compétences requises
            $table->date('date_publication')->nullable();    // date de publication de l'offre
            $table->boolean('est_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offre_emplois');
    }
};
