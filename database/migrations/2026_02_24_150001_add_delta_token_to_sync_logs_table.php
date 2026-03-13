<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sync_logs', function (Blueprint $table): void {
            $table->string('delta_token')->nullable()->after('error_message');
            $table->string('last_sync_filter')->nullable()->after('delta_token');
        });
    }

    public function down(): void
    {
        Schema::table('sync_logs', function (Blueprint $table): void {
            $table->dropColumn(['delta_token', 'last_sync_filter']);
        });
    }
};
