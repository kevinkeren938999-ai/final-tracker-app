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
        Schema::table('sap_data', function (Blueprint $table) {
            // Perintah untuk MENGHAPUS batasan unik dari kolom site_id
            $table->dropUnique(['site_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sap_data', function (Blueprint $table) {
            // Perintah untuk MENGEMBALIKAN batasan unik jika migrasi dibatalkan
            $table->unique('site_id');
        });
    }
};