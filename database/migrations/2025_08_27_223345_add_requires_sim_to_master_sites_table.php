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
    Schema::table('master_sites', function (Blueprint $table) {
        // Menambahkan kolom boolean baru setelah 'updated_at'
        // Defaultnya 'false' (atau 0) yang berarti tidak butuh SIM
        $table->boolean('requires_sim')->default(false)->after('updated_at');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sites', function (Blueprint $table) {
            //
        });
    }
};
