<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\TimeEntry;
use App\Services\ClientDomainParserService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillClientFromDescriptions extends Command
{
    protected $signature = 'app:backfill-clients
                            {--dry-run : Show what would happen without making changes}';

    protected $description = 'Parse client domains from time-entry descriptions, create Client records, and link client_id.';

    public function handle(ClientDomainParserService $parser): int
    {
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->info('=== DRY RUN — no changes will be written ===');
        }

        $entries = TimeEntry::query()
            ->select(['id', 'description', 'client_id'])
            ->get();

        $this->info("Scanning {$entries->count()} time entries…");

        /** @var array<string, string> $domainToClientId */
        $domainToClientId = Client::query()
            ->whereNotNull('email_domain')
            ->pluck('id', 'email_domain')
            ->all();

        $created = 0;
        $linked = 0;
        $skipped = 0;

        foreach ($entries as $entry) {
            $domain = $parser->extractDomain($entry->description);

            if ($domain === null || $parser->isExcluded($domain)) {
                $skipped++;

                continue;
            }

            if (!isset($domainToClientId[$domain])) {
                $clientName = $parser->domainToClientName($domain);

                if ($dryRun) {
                    $this->line("  [CREATE] Client: {$clientName} ({$domain})");
                    $domainToClientId[$domain] = 'dry-run-id';
                    $created++;
                } else {
                    $client = Client::create([
                        'name' => $clientName,
                        'email_domain' => $domain,
                        'is_active' => true,
                    ]);
                    $domainToClientId[$domain] = $client->id;
                    $created++;
                }
            }

            $clientId = $domainToClientId[$domain];

            if ($entry->client_id !== $clientId) {
                if ($dryRun) {
                    $this->line("  [LINK] Entry {$entry->id} → {$domain}");
                } else {
                    DB::table('time_entries')
                        ->where('id', $entry->id)
                        ->update(['client_id' => $clientId, 'updated_at' => now()]);
                }
                $linked++;
            }
        }

        $this->newLine();
        $this->info("Clients created: {$created}");
        $this->info("Entries linked:  {$linked}");
        $this->info("Entries skipped: {$skipped} (no parseable domain)");

        if ($dryRun) {
            $this->newLine();
            $this->warn('Run without --dry-run to apply changes.');
        }

        return self::SUCCESS;
    }
}
