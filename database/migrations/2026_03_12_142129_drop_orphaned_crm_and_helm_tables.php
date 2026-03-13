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
        Schema::dropIfExists('airtable_invoices');
        Schema::dropIfExists('airtable_deals');
        Schema::dropIfExists('airtable_projects');
        Schema::dropIfExists('airtable_accounts');
        Schema::dropIfExists('airtable_subscriptions');
        Schema::dropIfExists('helm_financials');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // These tables belonged to removed CRM and Helm integrations.
        // They are intentionally not re-created.
    }
};
