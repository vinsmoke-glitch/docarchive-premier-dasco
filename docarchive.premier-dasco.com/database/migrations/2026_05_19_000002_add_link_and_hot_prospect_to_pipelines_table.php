<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {

            // Link meeting online (Google Meet, Zoom, Teams, dll)
            $table->string('link')->nullable()->after('pemberi_kerja');

            // Hot Prospect — hanya superadmin yang bisa toggle
            $table->boolean('is_hot_prospect')->default(false)->after('pic');

        });
    }

    public function down(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            $table->dropColumn(['link', 'is_hot_prospect']);
        });
    }
};
