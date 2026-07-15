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
    Schema::create('pipelines', function (Blueprint $table) {

        $table->id();

        $table->string('pekerjaan');
        $table->string('jenis_pekerjaan');
        $table->string('pemberi_kerja');
        $table->string('nilai_pekerjaan');
        $table->string('durasi');
        $table->string('status');
        $table->string('pic');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pipelines');
    }
};
