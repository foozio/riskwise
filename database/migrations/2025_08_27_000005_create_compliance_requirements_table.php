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
        Schema::create('compliance_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_id')->constrained('compliance_frameworks')->onDelete('cascade');
            $table->string('clause')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('frequency')->default('annual'); // annual, semi-annual, quarterly, monthly
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compliance_requirements');
    }
};