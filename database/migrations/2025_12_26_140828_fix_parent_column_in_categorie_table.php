<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void{
    Schema::table('categorie', function (Blueprint $table) {

        // supprimer l'ancienne colonne incorrecte
        $table->dropColumn('parent');

    });

    Schema::table('categorie', function (Blueprint $table) {

        // recréer correctement
        $table->unsignedBigInteger('parent')->nullable()->after('nom');

        $table->foreign('parent')
              ->references('id')
              ->on('categorie')
              ->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categorie', function (Blueprint $table) {
            //
        });
    }
};
