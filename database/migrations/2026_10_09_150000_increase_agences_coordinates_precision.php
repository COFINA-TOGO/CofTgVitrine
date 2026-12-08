<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Coordonnées GPS précises (7 décimales ≈ 1 cm) pour la carte interactive des agences.
     * decimal(8,2) arrondissait au km près.
     */
    public function up(): void
    {
        Schema::table('agences', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->change();
            $table->decimal('longitude', 10, 7)->change();
        });
    }

    public function down(): void
    {
        Schema::table('agences', function (Blueprint $table) {
            $table->decimal('latitude', 8, 2)->change();
            $table->decimal('longitude', 8, 2)->change();
        });
    }
};
