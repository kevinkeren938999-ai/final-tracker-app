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
            if (Schema::hasColumn('tickets', 'pic_manual')) {
                $table->dropColumn('pic_manual');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Perintah untuk mengembalikan kolom jika migrasi di-rollback
            $table->string('pic_manual')->nullable()->after('subcont');
        });
    }
};