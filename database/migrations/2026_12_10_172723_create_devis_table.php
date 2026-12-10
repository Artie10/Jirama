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
    Schema::create('devis', function (Blueprint $table) {
        $table->id();

        $table->string('NumDossier', 50);

        $table->string('Materiel');
        $table->decimal('Quantite', 10, 2);
        $table->string('Unite', 30);

        $table->decimal('PrixUnitaire', 12, 2);
        $table->decimal('Montant', 12, 2);

        $table->timestamps();

        $table->foreign('NumDossier')
            ->references('NumDossier')
            ->on('dossiers')
            ->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('devis');
}
};
