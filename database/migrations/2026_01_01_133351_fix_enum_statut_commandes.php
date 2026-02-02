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
    Schema::table('commandes', function (Blueprint $table) {
    $table->enum('statut', [
        'en_attente',
        'confirmee',
        'en_preparation',
        'en_livraison',
        'livree',
        'annulee'
    ])->change();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
