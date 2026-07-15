<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            $table->string('pic_jabatan')->nullable()->after('pic');
            $table->string('pic_hp')->nullable()->after('pic_jabatan');
            $table->string('pic_email')->nullable()->after('pic_hp');
        });
    }

    public function down(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            $table->dropColumn(['pic_jabatan', 'pic_hp', 'pic_email']);
        });
    }
};
