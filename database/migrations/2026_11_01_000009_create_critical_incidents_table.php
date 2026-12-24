<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('critical_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_code')->unique();
            $table->string('title');
            $table->string('incident_category');
            $table->string('bssn_severity');
            $table->string('affected_zone');
            $table->text('chronology');
            $table->text('immediate_action');
            $table->dateTime('detected_at');
            $table->dateTime('escalation_deadline');
            $table->dateTime('escalated_at')->nullable();
            $table->string('escalation_status');
            $table->string('incident_status');
            $table->foreignId('reported_by_id')->constrained('users');
            $table->foreignId('escalated_by_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('critical_incidents');
    }
};
