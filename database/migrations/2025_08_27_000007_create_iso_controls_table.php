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
        Schema::create('iso_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('clause');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('control_type')->nullable(); // preventive, detective, corrective
            $table->string('implementation_status')->default('planned'); // planned, implemented, operational, ineffective
            $table->text('implementation_evidence')->nullable();
            $table->date('implementation_date')->nullable();
            $table->date('review_date')->nullable();
            $table->integer('effectiveness_rating')->nullable(); // 1-5 scale
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iso_controls');
    }
};