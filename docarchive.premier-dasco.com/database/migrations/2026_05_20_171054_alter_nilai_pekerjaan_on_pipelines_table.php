<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {

            $table->bigInteger('nilai_pekerjaan')
                  ->default(0)
                  ->change();

        });
    }

    public function down(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {

            $table->string('nilai_pekerjaan')
                  ->change();

        });
    }
};