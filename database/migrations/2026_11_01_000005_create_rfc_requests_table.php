<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfc_requests', function (Blueprint $table) {
            $table->id();
            $table->string('rfc_number')->unique();
            $table->string('title');
            $table->string('system_zone');
            $table->text('description');
            $table->text('yard_operational_impact');
            $table->string('risk_level');
            $table->date('submission_date');
            $table->date('planned_execution_date');
            $table->integer('lead_time_days');
            $table->boolean('is_h3_compliant');
            $table->text('rollback_plan');
            $table->integer('rollback_duration_minutes');
            $table->boolean('is_rollback_valid');
            $table->string('maintenance_window')->nullable();
            $table->string('status');
            $table->text('review_notes')->nullable();
            $table->foreignId('requested_by_id')->constrained('users');
            $table->foreignId('approved_by_id')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfc_requests');
    }
};
