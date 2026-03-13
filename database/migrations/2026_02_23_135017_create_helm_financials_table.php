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
        Schema::create('helm_financials', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('airtable_record_id')->unique();
            $table->string('period_label');
            $table->integer('period_month');
            $table->integer('period_year');
            $table->string('division');
            $table->decimal('revenue', 12, 2);
            $table->decimal('expenses', 12, 2);
            $table->decimal('profit', 12, 2);
            $table->decimal('margin_percent', 8, 2);
            $table->timestamp('synced_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('helm_financials');
    }
};
