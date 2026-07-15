<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pipelines', function (Blueprint $table) {
            if (!Schema::hasColumn('pipelines', 'cp1_name'))     $table->string('cp1_name')->nullable()->after('is_hot_prospect');
            if (!Schema::hasColumn('pipelines', 'cp1_jabatan'))  $table->string('cp1_jabatan')->nullable()->after('cp1_name');
            if (!Schema::hasColumn('pipelines', 'cp1_hp'))       $table->string('cp1_hp')->nullable()->after('cp1_jabatan');
            if (!Schema::hasColumn('pipelines', 'cp1_email'))    $table->string('cp1_email')->nullable()->after('cp1_hp');
            if (!Schema::hasColumn('pipelines', 'cp2_name'))     $table->string('cp2_name')->nullable()->after('cp1_email');
            if (!Schema::hasColumn('pipelines', 'cp2_jabatan'))  $table->string('cp2_jabatan')->nullable()->after('cp2_name');
            if (!Schema::hasColumn('pipelines', 'cp2_hp'))       $table->string('cp2_hp')->nullable()->after('cp2_jabatan');
            if (!Schema::hasColumn('pipelines', 'cp2_email'))    $table->string('cp2_email')->nullable()->after('cp2_hp');
            if (!Schema::hasColumn('pipelines', 'cp3_name'))     $table->string('cp3_name')->nullable()->after('cp2_email');
            if (!Schema::hasColumn('pipelines', 'cp3_jabatan'))  $table->string('cp3_jabatan')->nullable()->after('cp3_name');
            if (!Schema::hasColumn('pipelines', 'cp3_hp'))       $table->string('cp3_hp')->nullable()->after('cp3_jabatan');
            if (!Schema::hasColumn('pipelines', 'cp3_email'))    $table->string('cp3_email')->nullable()->after('cp3_hp');
            if (!Schema::hasColumn('pipelines', 'internal_pic')) $table->string('internal_pic')->nullable()->after('cp3_email');
        });

        $cols = array_column(DB::select("SHOW COLUMNS FROM pipelines"), 'Field');
        if (in_array('pic', $cols))         DB::statement('UPDATE pipelines SET cp1_name    = pic         WHERE cp1_name    IS NULL OR cp1_name    = ""');
        if (in_array('pic_jabatan', $cols)) DB::statement('UPDATE pipelines SET cp1_jabatan = pic_jabatan WHERE cp1_jabatan IS NULL OR cp1_jabatan = ""');
        if (in_array('pic_hp', $cols))      DB::statement('UPDATE pipelines SET cp1_hp      = pic_hp      WHERE cp1_hp      IS NULL OR cp1_hp      = ""');
        if (in_array('pic_email', $cols))   DB::statement('UPDATE pipelines SET cp1_email   = pic_email   WHERE cp1_email   IS NULL OR cp1_email   = ""');

        Schema::table('pipelines', function (Blueprint $table) use ($cols) {
            $drop = array_values(array_intersect(['pic', 'pic_jabatan', 'pic_hp', 'pic_email'], $cols));
            if (!empty($drop)) $table->dropColumn($drop);
        });

        if (!Schema::hasTable('pipeline_comments')) {
            Schema::create('pipeline_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pipeline_id')->constrained('pipelines')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->text('content');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pipeline_comments');
        Schema::table('pipelines', function (Blueprint $table) {
            if (!Schema::hasColumn('pipelines', 'pic'))         $table->string('pic')->nullable();
            if (!Schema::hasColumn('pipelines', 'pic_jabatan')) $table->string('pic_jabatan')->nullable();
            if (!Schema::hasColumn('pipelines', 'pic_hp'))      $table->string('pic_hp')->nullable();
            if (!Schema::hasColumn('pipelines', 'pic_email'))   $table->string('pic_email')->nullable();
        });
        DB::statement('UPDATE pipelines SET pic = cp1_name, pic_jabatan = cp1_jabatan, pic_hp = cp1_hp, pic_email = cp1_email');
        Schema::table('pipelines', function (Blueprint $table) {
            $cols = array_column(DB::select("SHOW COLUMNS FROM pipelines"), 'Field');
            $drop = array_values(array_intersect(['cp1_name','cp1_jabatan','cp1_hp','cp1_email','cp2_name','cp2_jabatan','cp2_hp','cp2_email','cp3_name','cp3_jabatan','cp3_hp','cp3_email','internal_pic'], $cols));
            if (!empty($drop)) $table->dropColumn($drop);
        });
    }
};
