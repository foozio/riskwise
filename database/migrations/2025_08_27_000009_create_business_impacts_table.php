<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('business_impacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('process_name');
            $table->text('process_description')->nullable();
            $table->integer('rto_hours')->nullable(); // Recovery Time Objective
            $table->integer('rpo_hours')->nullable(); // Recovery Point Objective
            $table->decimal('financial_impact_per_hour', 10, 2)->nullable();
            $table->integer('priority')->default(3); // 1-5 scale (1 = highest priority)
            $table->text('critical_resources')->nullable();
            $table->text('dependencies')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_impacts');
    }
};