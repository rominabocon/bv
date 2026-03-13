<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('freedcamp_entry_id')->unique();
            $table->uuid('task_id')->nullable();
            $table->uuid('member_id')->nullable();
            $table->uuid('client_id')->nullable();
            $table->integer('duration_minutes');
            $table->string('code_prefix')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('logged_at')->index();
            $table->boolean('sop_compliant')->default(false);
            $table->json('violation_types')->nullable();
            $table->timestamps();

            $table->index('task_id');
            $table->index('member_id');
            $table->index('client_id');
            $table->foreign('task_id')->references('id')->on('freedcamp_tasks')->nullOnDelete();
            $table->foreign('member_id')->references('id')->on('team_members')->nullOnDelete();
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_entries');
    }
};
