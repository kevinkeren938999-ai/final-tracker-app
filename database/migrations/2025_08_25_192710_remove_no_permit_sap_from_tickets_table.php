<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Perintah untuk menghapus kolom
            $table->dropColumn('no_permit_sap');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Perintah untuk mengembalikan kolom jika migrasi di-rollback
            $table->string('no_permit_sap')->nullable()->after('no_permit');
        });
    }
};