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
        // Ini adalah kode yang benar untuk membuat kolom sim_type
        $table->string('sim_type')->nullable()->after('updated_at');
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
