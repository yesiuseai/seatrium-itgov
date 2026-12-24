<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_logs', function (Blueprint $table) {
            $table->id();
            $table->string('evaluation_week');
            $table->date('evaluation_date');
            $table->decimal('uptime_percentage', 6, 3);
            $table->integer('p1_response_minutes');
            $table->decimal('backup_success_percentage', 5, 2);
            $table->integer('total_tickets');
            $table->integer('resolved_tickets');
            $table->boolean('is_uptime_compliant');
            $table->boolean('is_response_compliant');
            $table->boolean('is_backup_compliant');
            $table->string('overall_status');
            $table->text('personnel_evaluation_notes')->nullable();
            $table->foreignId('evaluated_by_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_logs');
    }
};
