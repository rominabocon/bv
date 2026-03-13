<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airtable_subscriptions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('airtable_record_id')->unique();
            $table->uuid('client_id')->nullable();
            $table->uuid('account_id')->nullable();
            $table->enum('status', ['active', 'past_due', 'cancelled', 'paused']);
            $table->decimal('monthly_amount', 12, 2);
            $table->string('billing_interval');
            $table->date('current_period_start')->nullable();
            $table->date('current_period_end')->nullable();
            $table->date('cancelled_at')->nullable();
            $table->timestamp('synced_at')->nullable();

            $table->timestamps();
        });

        Schema::table('airtable_subscriptions', function (Blueprint $table): void {
            if (Schema::hasTable('clients')) {
                $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            }

            if (Schema::hasTable('accounts')) {
                $table->foreign('account_id')->references('id')->on('accounts')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airtable_subscriptions');
    }
};
