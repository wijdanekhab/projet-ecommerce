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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('total',10,2);
            $table->enum('statut',[
                'en_attente',
                'confirmé',
                'en_preparation',
                'en_livraison',
                'livrée',
                'annule'
            ])->default('en_attente');
            $table->foreignId('livreure_id')->nullable()->constrained('utilisateures');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
