<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_health_scores', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->decimal('overall_score', 6, 2);
            $table->decimal('sentiment_score', 6, 2);
            $table->decimal('response_score', 6, 2);
            $table->decimal('task_score', 6, 2);
            $table->decimal('issue_score', 6, 2);
            $table->decimal('comm_score', 6, 2);
            $table->enum('health_label', ['healthy', 'monitor', 'at_risk']);
            $table->dateTime('calculated_at');
            $table->timestamps();

            $table->index('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_health_scores');
    }
};
