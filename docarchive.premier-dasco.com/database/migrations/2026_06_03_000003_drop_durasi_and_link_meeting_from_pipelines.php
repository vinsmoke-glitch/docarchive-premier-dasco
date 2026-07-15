<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            if (Schema::hasColumn('pipelines', 'durasi'))        $table->dropColumn('durasi');
            if (Schema::hasColumn('pipelines', 'link_meeting'))  $table->dropColumn('link_meeting');
        });
    }

    public function down(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            if (!Schema::hasColumn('pipelines', 'link_meeting')) $table->string('link_meeting')->nullable();
            if (!Schema::hasColumn('pipelines', 'durasi'))       $table->string('durasi')->nullable();
        });
    }
};
