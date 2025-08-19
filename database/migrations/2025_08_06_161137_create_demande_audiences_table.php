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
        Schema::create('demande_audiences', function (Blueprint $table) {
             $table->bigIncrements('id_demande'); // ID principal
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone');
            $table->string('type_audience'); // ex: "Demande d'audience", "Plainte"
            $table->date('date_dmd')->nullable();
            $table->text('objet');
            $table->string('piece_jointe')->nullable();
            $table->string('code_suivi')->unique();
            $table->string('statut')->default('En attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_audiences');
    }
};
