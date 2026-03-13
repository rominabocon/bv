<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airtable_deals', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('airtable_record_id')->unique();
            $table->uuid('client_id')->nullable();
            $table->string('name')->nullable();
            $table->string('stage')->nullable();
            $table->decimal('deal_value', 12, 2)->nullable();
            $table->string('deal_type')->nullable();
            $table->decimal('probability', 5, 2)->nullable();
            $table->date('last_activity_date')->nullable();
            $table->integer('days_since_activity')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::table('airtable_deals', function (Blueprint $table): void {
            if (Schema::hasTable('clients')) {
                $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airtable_deals');
    }
};
