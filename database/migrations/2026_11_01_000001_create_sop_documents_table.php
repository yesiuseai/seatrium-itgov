<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_documents', function (Blueprint $table) {
            $table->id();
            $table->string('sop_code')->unique();
            $table->string('doc_number');
            $table->string('title');
            $table->string('cobit_domain');
            $table->string('cobit_processes');
            $table->string('external_standards');
            $table->text('objective');
            $table->json('operational_steps')->nullable();
            $table->string('version');
            $table->date('effective_date');
            $table->foreignId('created_by_id')->constrained('users');
            $table->foreignId('reviewed_by_id')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_by_id')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_documents');
    }
};
