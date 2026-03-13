<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_records', function (Blueprint $table): void {
            $table->string('graph_message_id')->nullable()->after('id');
            $table->unique('graph_message_id');
        });
    }

    public function down(): void
    {
        Schema::table('email_records', function (Blueprint $table): void {
            $table->dropUnique(['graph_message_id']);
            $table->dropColumn('graph_message_id');
        });
    }
};
