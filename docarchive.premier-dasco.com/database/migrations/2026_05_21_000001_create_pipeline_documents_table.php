<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pipeline_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pipeline_id')
                  ->constrained('pipelines')
                  ->onDelete('cascade');
            $table->string('fase');         // Proposal, Meeting, Ongoing, Done, Lainnya
            $table->string('judul');
            $table->text('catatan')->nullable();
            $table->string('file_path');    // path di storage/app/private/pipeline-docs/
            $table->string('file_name');    // nama asli file
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pipeline_documents');
    }
};
