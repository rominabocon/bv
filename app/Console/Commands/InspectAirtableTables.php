<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class InspectAirtableTables extends Command
{
    protected $signature = 'tip:inspect-tables';

    protected $description = 'List Airtable table names for the PM base.';

    public function handle(): int
    {
        $airtable = config('services.airtable');
        $token = $airtable['api_key'] ?? null;

        if (!$token) {
            $this->error('Missing AIRTABLE_API_KEY in configuration.');
            return Command::FAILURE;
        }

        $bases = [
            'PM' => $airtable['base_id_pm'] ?? null,
        ];

        foreach ($bases as $label => $baseId) {
            if (!$baseId) {
                $this->error("Missing Airtable base ID for {$label}.");
                continue;
            }

            $url = "https://api.airtable.com/v0/meta/bases/{$baseId}/tables";
            $response = Http::withToken($token)->get($url);

            if (!$response->successful()) {
                $this->error("Failed to fetch {$label} tables: {$response->status()}");
                $this->line((string) $response->body());
                continue;
            }

            $tables = collect($response->json('tables', []))
                ->map(fn ($table) => is_array($table) ? ($table['name'] ?? null) : null)
                ->filter()
                ->values();

            $this->info("{$label} base ({$baseId}) tables:");

            foreach ($tables as $name) {
                $this->line('- '.$name);
            }
        }

        return Command::SUCCESS;
    }
}
