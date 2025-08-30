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
        Schema::table('pics', function (Blueprint $table) {
            // Menambahkan kolom nomor telepon setelah kolom 'name'
            $table->string('phone_number')->nullable()->after('name');
            // Menambahkan kolom nomor ID PIC setelah kolom 'phone_number'
            $table->string('pic_id_number')->nullable()->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pics', function (Blueprint $table) {
            // Menghapus kolom jika migrasi di-rollback
            $table->dropColumn('phone_number');
            $table->dropColumn('pic_id_number');
        });
    }
};