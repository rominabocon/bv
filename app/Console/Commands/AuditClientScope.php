<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AuditClientScope extends Command
{
    protected $signature = 'tip:audit-clients';

    protected $description = 'Audit client scope for divisions and stripe account mapping.';

    public function handle(): int
    {
        $this->line('Client scope audit');
        $this->line('------------------');

    $allowedDivisions = (string) config('services.airtable.allowed_divisions', '');
        $clientSources = (string) config('services.airtable.client_sources', 'customers');

        $this->line('Allowed divisions: '.($allowedDivisions !== '' ? $allowedDivisions : '(none)'));
        $this->line('Client sources: '.$clientSources);

        $totalClients = DB::table('clients')->count();
        $this->line('Total clients: '.$totalClients);

        $divisionCounts = DB::table('clients')
            ->select('division', DB::raw('count(*) as total'))
            ->groupBy('division')
            ->orderBy('total', 'desc')
            ->get()
            ->map(function ($row): array {
                return [
                    'division' => $row->division ?? '(none)',
                    'total' => $row->total,
                ];
            })
            ->all();

        if ($divisionCounts !== []) {
            $this->table(['division', 'total'], $divisionCounts);
        }

        $allowed = array_filter(array_map('trim', explode(',', $allowedDivisions)), fn (string $value) => $value !== '');
        if ($allowed !== []) {
            $missingDivision = DB::table('clients')->whereNull('division')->count();
            if ($missingDivision > 0) {
                $this->warn("{$missingDivision} client(s) missing division.");
            }

            $outOfScope = DB::table('clients')
                ->whereNotNull('division')
                ->whereNotIn('division', $allowed)
                ->count();

            if ($outOfScope > 0) {
                $this->error("{$outOfScope} client(s) outside allowed divisions.");
                return Command::FAILURE;
            }
        }

        $brightMatches = DB::table('clients')
            ->where('name', 'ilike', '%bright%')
            ->orWhere('email_domain', 'ilike', '%bright%')
            ->select('name', 'primary_email', 'email_domain')
            ->orderBy('name')
            ->limit(25)
            ->get()
            ->map(function ($row): array {
                return [
                    'name' => $row->name,
                    'primary_email' => $row->primary_email,
                    'email_domain' => $row->email_domain,
                ];
            })
            ->all();

        if ($brightMatches !== []) {
            $this->line('Clients matching "bright" in name/email:');
            $this->table(['name', 'primary_email', 'email_domain'], $brightMatches);
        } else {
            $this->line('No clients matched "bright" in name/email.');
        }

        return Command::SUCCESS;
    }
}
