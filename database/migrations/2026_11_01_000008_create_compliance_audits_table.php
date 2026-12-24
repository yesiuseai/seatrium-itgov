<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compliance_audits', function (Blueprint $table) {
            $table->id();
            $table->string('audit_code')->unique();
            $table->string('audit_type');
            $table->string('title');
            $table->string('standard_ref');
            $table->date('last_execution_date');
            $table->date('next_due_date');
            $table->integer('interval_months');
            $table->text('findings_summary');
            $table->string('compliance_status');
            $table->foreignId('auditor_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_audits');
    }
};
