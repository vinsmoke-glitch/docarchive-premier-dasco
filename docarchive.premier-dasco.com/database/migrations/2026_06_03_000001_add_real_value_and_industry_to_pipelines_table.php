<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            if (!Schema::hasColumn('pipelines', 'real_value')) {
                $table->bigInteger('real_value')->default(0)->after('nilai_pekerjaan');
            }
            if (!Schema::hasColumn('pipelines', 'industry_category')) {
                $table->string('industry_category')->nullable()->after('jenis_pekerjaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            if (Schema::hasColumn('pipelines', 'real_value'))        $table->dropColumn('real_value');
            if (Schema::hasColumn('pipelines', 'industry_category')) $table->dropColumn('industry_category');
        });
    }
};
