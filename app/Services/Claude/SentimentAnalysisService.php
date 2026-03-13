<?php

namespace App\Services\Claude;

use App\Models\EmailRecord;
use Illuminate\Support\Arr;

class SentimentAnalysisService
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You are a sentiment classifier for a WordPress agency. Classify the overall sentiment for the email thread as exactly one of: positive, neutral, negative, at_risk.
Return STRICT JSON with keys: sentiment (string), score (number 0-1), summary (string), flags (array of strings), implied_tasks (array of strings).
Do not include markdown or extra text.
PROMPT;

    public function __construct(private readonly ClaudeApiClient $client)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function analyzeThread(string $threadId, string $emailText, string $clientName): ?array
    {
        $payload = [
            'thread_id' => $threadId,
            'client_name' => $clientName,
            'email_text' => $emailText,
        ];

        $result = $this->client->sendMessageAsJson(self::SYSTEM_PROMPT, json_encode($payload, JSON_THROW_ON_ERROR));

        if ($result === null) {
            return null;
        }

        EmailRecord::query()
            ->where('thread_id', $threadId)
            ->update([
                'sentiment_label' => Arr::get($result, 'sentiment'),
                'sentiment_score' => Arr::get($result, 'score'),
                'flags' => Arr::get($result, 'flags'),
                'is_processed' => true,
                'updated_at' => now(),
            ]);

        return $result;
    }

    public function analyzeUnprocessedEmails(): int
    {
        $processed = 0;

        EmailRecord::query()
            ->where('is_processed', false)
            ->orderBy('sent_at')
            ->chunk(10, function ($records) use (&$processed): void {
                foreach ($records as $record) {
                    $result = $this->analyzeThread(
                        $record->thread_id,
                        (string) $record->body_excerpt,
                        (string) ($record->client?->name ?? 'Client')
                    );
                    if ($result !== null) {
                        $processed++;
                    }
                }
            });

        return $processed;
    }
}
