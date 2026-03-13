<?php

namespace App\Services\Graph;

use App\Models\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ClientEmailMapper
{
    private const CACHE_KEY = 'graph.clients';

    public function identifyClient(array $emailAddresses): ?string
    {
        $emails = collect($emailAddresses)
            ->filter(fn ($email) => is_string($email) && $email !== '')
            ->map(fn (string $email) => strtolower($email))
            ->values();

        if ($emails->isEmpty()) {
            return null;
        }

        $clients = $this->getClients();

        $primaryLookup = $clients->keyBy(fn (Client $client) => strtolower($client->primary_email));

        foreach ($emails as $email) {
            if ($primaryLookup->has($email)) {
                return $primaryLookup->get($email)->id;
            }
        }

        return null;
    }

    /**
     * @return Collection<int, Client>
     */
    private function getClients(): Collection
    {
        return Cache::remember(self::CACHE_KEY, 600, function () {
            $query = Client::query()->select(['id', 'name', 'primary_email', 'email_domain']);

            $allowedEmails = $this->getAllowedClientEmails();

            if ($allowedEmails !== []) {
                $query->whereIn('primary_email', $allowedEmails);
            }

            return $query->get();
        });
    }

    /**
     * @return array<int, string>
     */
    private function getAllowedClients(): array
    {
        $raw = (string) config('services.airtable.allowed_clients', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return $values;
    }

    /**
     * @return array<int, string>
     */
    private function getAllowedClientDomains(): array
    {
        $raw = (string) config('services.airtable.allowed_client_domains', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }

    /**
     * @return array<int, string>
     */
    private function getAllowedClientEmails(): array
    {
        $raw = (string) config('services.airtable.allowed_client_emails', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }
}
