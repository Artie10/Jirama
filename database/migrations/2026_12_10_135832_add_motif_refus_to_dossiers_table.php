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
    Schema::table('dossiers', function (Blueprint $table) {
        $table->string('motif_refus')->nullable();
    });
}

public function down(): void
{
    Schema::table('dossiers', function (Blueprint $table) {
        $table->dropColumn('motif_refus');
    });
}
};
