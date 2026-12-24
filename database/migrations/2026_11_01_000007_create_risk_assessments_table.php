<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('risk_code')->unique();
            $table->foreignId('asset_id')->nullable()->constrained('it_ot_assets')->nullOnDelete();
            $table->string('zone');
            $table->text('threat_description');
            $table->integer('likelihood');
            $table->integer('impact');
            $table->integer('risk_score');
            $table->string('risk_level');
            $table->text('mitigation_plan');
            $table->string('standard_reference');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
