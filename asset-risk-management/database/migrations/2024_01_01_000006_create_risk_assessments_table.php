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
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('risk_id')->constrained()->onDelete('cascade');
            $table->foreignId('assessed_by')->constrained('users')->onDelete('cascade');
            $table->date('assessment_date');
            $table->integer('probability'); // 1-100 percentage
            $table->enum('impact', ['low', 'moderate', 'high', 'critical']);
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical']);
            $table->integer('mitigation_effectiveness')->nullable(); // 1-100 percentage
            $table->integer('residual_risk')->nullable(); // 1-100 percentage
            $table->text('recommendations')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['risk_id', 'assessment_date']);
            $table->index('assessed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
