<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->enum('severity', ['critical', 'high', 'medium', 'low']);
            $table->uuid('client_id')->nullable();
            $table->uuid('member_id')->nullable();
            $table->text('description');
            $table->dateTime('triggered_at');
            $table->dateTime('dismissed_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index('client_id');
            $table->index('member_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            $table->foreign('member_id')->references('id')->on('team_members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
