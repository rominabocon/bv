<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            $table->string('primary_email')->nullable()->default(null)->change();
            $table->decimal('contract_hours', 10, 2)->nullable()->default(null)->change();
            $table->decimal('monthly_rate', 12, 2)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            $table->string('primary_email')->nullable(false)->change();
            $table->decimal('contract_hours', 10, 2)->nullable(false)->change();
            $table->decimal('monthly_rate', 12, 2)->nullable(false)->change();
        });
    }
};
