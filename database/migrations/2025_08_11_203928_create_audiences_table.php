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
        Schema::create('audiences', function (Blueprint $table) {
            $table->id('idAudience');
            $table->date('dateAudience');
            $table->time('heure');
            $table->string('lieu');
            $table->foreignId('id_demande')->constrained('demande_audiences')->onDelete('cascade');
            $table->foreignId('idPlage')->constrained('page_horaires')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audiences');
    }
};
