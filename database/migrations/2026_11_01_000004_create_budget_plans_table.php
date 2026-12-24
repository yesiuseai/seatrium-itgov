<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_plans', function (Blueprint $table) {
            $table->id();
            $table->string('budget_code')->unique();
            $table->integer('fiscal_year');
            $table->foreignId('asset_id')->nullable()->constrained('it_ot_assets')->nullOnDelete();
            $table->string('program_name');
            $table->string('budget_type');
            $table->integer('priority_rank');
            $table->text('justification');
            $table->decimal('requested_amount', 15, 2);
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->string('status');
            $table->foreignId('submitted_by_id')->constrained('users');
            $table->foreignId('approved_by_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_plans');
    }
};
