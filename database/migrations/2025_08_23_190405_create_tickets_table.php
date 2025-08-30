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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('requestor')->nullable();
        $table->string('site_id');
        $table->string('tp_id');
        $table->string('site_name');
        $table->string('tp_name'); // Menggantikan kolom 'TP'
        $table->string('activity');
        $table->string('new_extend');
        $table->string('caf_permit_lama')->nullable();
        $table->string('subcont')->default('GIT');
        $table->foreignId('pic_id')->nullable()->constrained(); // Terhubung ke tabel pics
        $table->date('request_date');
        $table->date('plan_date')->nullable();
        $table->date('release_date')->nullable();
        $table->date('permit_start')->nullable();
        $table->date('permit_end')->nullable();
        $table->string('no_permit')->nullable();

        // Kolom ini ada di excel Anda, kita tambahkan juga
        $table->string('no_permit_sap')->nullable(); 

        $table->string('status_permit');
        $table->text('remarks')->nullable(); // Menggantikan kolom 'Remark'
        $table->string('link_file')->nullable(); // Untuk menyimpan link file SAP/SIM nanti
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
