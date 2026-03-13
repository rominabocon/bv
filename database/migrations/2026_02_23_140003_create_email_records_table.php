<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('thread_id');
            $table->uuid('client_id');
            $table->string('sender_email');
            $table->json('recipient_emails');
            $table->string('subject');
            $table->text('body_excerpt');
            $table->dateTime('sent_at')->index();
            $table->dateTime('first_replied_at')->nullable();
            $table->integer('response_time_minutes')->nullable();
            $table->decimal('sentiment_score', 6, 2)->nullable();
            $table->string('sentiment_label')->nullable();
            $table->boolean('has_attachments')->default(false);
            $table->json('flags')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->timestamps();

            $table->index('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_records');
    }
};
