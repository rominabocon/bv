<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('freedcamp_tasks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('freedcamp_task_id')->unique();
            $table->string('project_id');
            $table->uuid('client_id')->nullable();
            $table->uuid('assignee_member_id')->nullable();
            $table->string('title');
            $table->enum('status', ['on_hold', 'open', 'in_progress', 'qa', 'done'])->index();
            $table->date('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->boolean('naming_convention_valid')->default(false);
            $table->integer('time_logged_minutes')->default(0);
            $table->timestamps();

            $table->index('client_id');
            $table->index('assignee_member_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            $table->foreign('assignee_member_id')->references('id')->on('team_members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('freedcamp_tasks');
    }
};
