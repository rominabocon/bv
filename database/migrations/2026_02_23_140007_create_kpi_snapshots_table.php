<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_snapshots', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('client_id')->nullable();
            $table->uuid('member_id')->nullable();
            $table->string('kpi_type');
            $table->decimal('value', 12, 2);
            $table->string('period');
            $table->dateTime('calculated_at');
            $table->timestamps();

            $table->index('client_id');
            $table->index('member_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            $table->foreign('member_id')->references('id')->on('team_members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_snapshots');
    }
};
