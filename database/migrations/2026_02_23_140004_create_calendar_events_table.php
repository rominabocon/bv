<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('client_id')->nullable();
            $table->uuid('organizer_member_id')->nullable();
            $table->string('title');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('duration_minutes');
            $table->json('attendee_emails');
            $table->boolean('is_recurring')->default(false);
            $table->boolean('has_follow_up_task')->default(false);
            $table->string('outlook_event_id')->unique();
            $table->timestamps();

            $table->index('client_id');
            $table->index('organizer_member_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            $table->foreign('organizer_member_id')->references('id')->on('team_members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
