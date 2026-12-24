<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('it_ot_assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->string('asset_name');
            $table->string('zone');
            $table->string('category');
            $table->string('location');
            $table->string('criticality');
            $table->integer('purchase_year');
            $table->date('eol_date');
            $table->string('lifecycle_status');
            $table->decimal('estimated_replacement_cost', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_ot_assets');
    }
};
