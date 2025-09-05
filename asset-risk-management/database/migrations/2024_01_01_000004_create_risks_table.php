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
            $table->foreignId('asset_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category');
            $table->integer('probability'); // 1-100 percentage
            $table->enum('impact', ['low', 'moderate', 'high', 'critical']);
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical']);
            $table->text('mitigation_plan')->nullable();
            $table->text('contingency_plan')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['active', 'mitigated', 'closed', 'monitoring'])->default('active');
            $table->date('assessed_date');
            $table->date('next_review_date')->nullable();
            $table->decimal('cost_impact', 15, 2)->nullable();
            $table->integer('time_impact')->nullable(); // in days
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['risk_level', 'status']);
            $table->index(['asset_id', 'status']);
            $table->index('assigned_to');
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
