<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airtable_invoices', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('airtable_record_id')->unique();
            $table->uuid('client_id')->nullable();
            $table->uuid('account_id')->nullable();
            $table->string('invoice_number');
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['draft', 'sent', 'paid', 'past_due', 'void']);
            $table->date('issued_at')->nullable();
            $table->date('due_date')->nullable();
            $table->date('paid_at')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('synced_at')->nullable();

            $table->timestamps();
        });

        Schema::table('airtable_invoices', function (Blueprint $table): void {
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
        Schema::dropIfExists('airtable_invoices');
    }
};
