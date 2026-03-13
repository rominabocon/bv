<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airtable_projects', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('airtable_record_id')->unique();
            $table->uuid('client_id')->nullable();
            $table->string('name')->nullable();
            $table->string('status')->nullable();
            $table->decimal('project_value', 12, 2)->nullable();
            $table->decimal('deposit_amount', 12, 2)->nullable();
            $table->date('deposit_due_date')->nullable();
            $table->date('final_payment_due_date')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::table('airtable_projects', function (Blueprint $table): void {
            if (Schema::hasTable('clients')) {
                $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airtable_projects');
    }
};
