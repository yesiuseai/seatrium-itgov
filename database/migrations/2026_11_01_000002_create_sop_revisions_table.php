<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sop_document_id')->constrained('sop_documents')->cascadeOnDelete();
            $table->string('version_number');
            $table->text('change_summary');
            $table->foreignId('revised_by_id')->constrained('users');
            $table->date('revision_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_revisions');
    }
};
