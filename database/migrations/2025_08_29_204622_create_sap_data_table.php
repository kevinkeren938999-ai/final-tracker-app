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
    Schema::create('sap_data', function (Blueprint $table) {
        $table->id();
        $table->string('site_id')->unique(); // Site ID akan menjadi kunci pencarian
        $table->string('no_sap');
        $table->string('sap_pic');
        $table->text('activity')->nullable();
        $table->date('active_until')->nullable();
        $table->timestamps();
    });
}
};
