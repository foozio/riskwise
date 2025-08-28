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
        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->integer('likelihood')->default(1); // 1-5 scale
            $table->integer('impact')->default(1); // 1-5 scale
            $table->integer('score')->storedAs('likelihood * impact');
            $table->string('status')->default('identified'); // identified, assessed, treated, monitored, closed
            $table->string('treatment_option')->nullable(); // mitigate, accept, transfer, avoid
            $table->text('treatment_plan')->nullable();
            $table->date('review_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risks');
    }
};