<?php

namespace App\Services;

class ClientDomainParserService
{
    /**
     * Domains that belong to internal tools and should not be treated as client domains.
     *
     * @var array<int, string>
     */
    private const EXCLUDED_DOMAINS = [
        'brightvessel.com',
        'support.brightvessel.com',
        'docs.brightvessel.com',
        'brighthosting.io',
        'brightcommerce.io',
        'brightplugins.com',
    ];

    /**
     * Extract a client domain from a time-entry description.
     *
     * Strategy:
     *  1. Structured SOP format: "OPS : domain.com | …"
     *  2. Fallback: first non-excluded domain found anywhere in the text.
     */
    public function extractDomain(?string $description): ?string
    {
        if ($description === null || $description === '') {
            return null;
        }

        $domain = $this->extractFromStructuredFormat($description);

        if ($domain === null) {
            $domain = $this->extractFromFreeText($description);
        }

        return $domain;
    }

    /**
     * Derive a human-readable client name from a domain.
     *
     * e.g. "hallmartcollectibles.com" → "Hallmartcollectibles"
     *      "walker-reid.com"          → "Walker Reid"
     */
    public function domainToClientName(string $domain): string
    {
        $sld = explode('.', $domain)[0];
        $name = str_replace(['-', '_'], ' ', $sld);

        return ucwords($name);
    }

    /**
     * Check whether a domain is on the exclusion list.
     */
    public function isExcluded(string $domain): bool
    {
        return in_array($domain, self::EXCLUDED_DOMAINS, true);
    }

    /**
     * Pattern 1: "OPS : domain.tld |" or "OPS: domain.tld |"
     * Also handles "Title  OPS: domain.tld | …"
     */
    private function extractFromStructuredFormat(string $description): ?string
    {
        if (preg_match('/OPS\s*:\s*(\S+\.\S+)\s*\|/i', $description, $matches)) {
            return $this->normalizeDomain($matches[1]);
        }

        return null;
    }

    /**
     * Pattern 2: any domain-like token (excluding URLs from brightvessel.com).
     */
    private function extractFromFreeText(string $description): ?string
    {
        if (preg_match_all('/([a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?\.(?:com|net|org|io|ca|us|co))\b/', $description, $matches)) {
            foreach ($matches[1] as $candidate) {
                $normalized = $this->normalizeDomain($candidate);
                if (!$this->isExcluded($normalized)) {
                    return $normalized;
                }
            }
        }

        return null;
    }

    /**
     * Lowercase and strip leading "www."
     */
    private function normalizeDomain(string $domain): string
    {
        $domain = mb_strtolower(trim($domain));
        $domain = preg_replace('/^www\./', '', $domain) ?? $domain;

        return $domain;
    }
}
