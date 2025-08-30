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
    Schema::create('master_sites', function (Blueprint $table) {
        $table->id();
        $table->string('site_id'); // Hapus ->unique() dari sini
        $table->string('tp_id');
        $table->string('site_name');
        $table->string('tp_name');
        $table->timestamps();

        // TAMBAHKAN BARIS INI
       
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_sites');
    }
};
