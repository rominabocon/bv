<?php

namespace App\Services\Sync;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

abstract class SyncBaseService
{
    public function getLastSyncTime(string $serviceName): ?Carbon
    {
        $log = DB::table('sync_logs')
            ->where('service_name', $serviceName)
            ->where('status', 'succeeded')
            ->orderByDesc('completed_at')
            ->first();

        if (!$log || !$log->completed_at) {
            return null;
        }

        return Carbon::parse($log->completed_at);
    }

    public function storeDeltaToken(string $serviceName, string $token): void
    {
        $log = DB::table('sync_logs')
            ->where('service_name', $serviceName)
            ->where('status', 'succeeded')
            ->orderByDesc('completed_at')
            ->first();

        if (!$log) {
            return;
        }

        DB::table('sync_logs')
            ->where('id', $log->id)
            ->update(['delta_token' => $token]);
    }

    public function getDeltaToken(string $serviceName): ?string
    {
        $log = DB::table('sync_logs')
            ->where('service_name', $serviceName)
            ->where('status', 'succeeded')
            ->orderByDesc('completed_at')
            ->first();

        if (!$log || !$log->delta_token) {
            return null;
        }

        return (string) $log->delta_token;
    }

    /**
     * @return array<int, string>
     */
    protected function getAllowedDivisions(): array
    {
        $raw = (string) config('services.airtable.allowed_divisions', '');
        if ($raw === '') {
            return [];
        }

        $values = array_filter(array_map('trim', explode(',', $raw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }

    protected function hasDivisionAllowlist(): bool
    {
        return $this->getAllowedDivisions() !== [];
    }

    /**
     * @return array<int, string>
     */
    protected function getAllowedClients(): array
    {
        $raw = (string) config('services.airtable.allowed_clients', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }

    /**
     * @return array<string, string>
     */
    protected function getAllowedClientsWithOriginalCase(): array
    {
        $raw = (string) config('services.airtable.allowed_clients', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        $map = [];
        foreach ($values as $value) {
            $map[mb_strtolower($value)] = $value;
        }

        return $map;
    }

    protected function hasClientAllowlist(): bool
    {
        return $this->getAllowedClients() !== [];
    }

    /**
     * @return array<int, string>
     */
    protected function getAllowedClientDomains(): array
    {
        $raw = (string) config('services.airtable.allowed_client_domains', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }

    protected function hasClientDomainAllowlist(): bool
    {
        return $this->getAllowedClientDomains() !== [];
    }

    /**
     * @return array<int, string>
     */
    protected function getAllowedClientEmails(): array
    {
        $raw = (string) config('services.airtable.allowed_client_emails', '');
        if ($raw === '') {
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');

        return array_values(array_map(fn (string $value) => mb_strtolower($value), $values));
    }

    protected function hasClientEmailAllowlist(): bool
    {
        return $this->getAllowedClientEmails() !== [];
    }

    protected function isClientEmailAllowed(?string $email): bool
    {
        $allowed = $this->getAllowedClientEmails();
        if ($allowed === []) {
            return true;
        }

        $normalized = $email !== null ? mb_strtolower(trim($email)) : '';
        if ($normalized === '') {
            return false;
        }

        return in_array($normalized, $allowed, true);
    }

    protected function isClientDomainAllowed(?string $domain): bool
    {
        $allowed = $this->getAllowedClientDomains();
        if ($allowed === []) {
            return true;
        }

        $normalized = $domain !== null ? mb_strtolower(trim($domain)) : '';
        if ($normalized === '') {
            return false;
        }

        return in_array($normalized, $allowed, true);
    }

    protected function isClientAllowed(?string $clientName): bool
    {
        $allowed = $this->getAllowedClients();
        if ($allowed === []) {
            return true;
        }

        $normalized = $clientName !== null ? mb_strtolower(trim($clientName)) : '';
        if ($normalized === '') {
            return false;
        }

        return in_array($normalized, $allowed, true);
    }

    protected function isDivisionAllowed(?string $division): bool
    {
        $allowed = $this->getAllowedDivisions();
        if ($allowed === []) {
            return true;
        }

        $normalized = $division !== null ? mb_strtolower(trim($division)) : '';
        if ($normalized === '') {
            return false;
        }

        return in_array($normalized, $allowed, true);
    }

    protected function shouldKeepScopedRow(?string $clientId): bool
    {
        if ($this->hasDivisionAllowlist() || $this->hasClientAllowlist() || $this->hasClientDomainAllowlist() || $this->hasClientEmailAllowlist()) {
            return $clientId !== null;
        }

        return true;
    }

}
