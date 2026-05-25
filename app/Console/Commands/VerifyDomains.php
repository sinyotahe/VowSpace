<?php

namespace App\Console\Commands;

use App\Models\Invitation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class VerifyDomains extends Command
{
    protected $signature = 'invitations:verify-domains
        {--force : Re-verify all unverified domains regardless of cache}';

    protected $description = 'Verify custom domain DNS TXT records for all invitations';

    public function handle(): int
    {
        $invitations = Invitation::whereNotNull('custom_domain')
            ->whereNull('domain_verified_at')
            ->get();

        if ($invitations->isEmpty()) {
            $this->info('No unverified domains found.');

            return self::SUCCESS;
        }

        $this->info("Checking {$invitations->count()} domain(s)...");

        $verified = 0;

        foreach ($invitations as $invitation) {
            $token = Cache::get('domain_verification_token_' . $invitation->id);

            if (! $token && ! $this->option('force')) {
                $this->warn("Skipping {$invitation->custom_domain} — no verification token in cache.");

                continue;
            }

            if (! $token) {
                $token = $invitation->id . '.' . md5($invitation->id . $invitation->slug . config('app.key'));
            }

            try {
                $records = dns_get_record($invitation->custom_domain, DNS_TXT);
            } catch (\Exception $e) {
                $this->error("DNS lookup failed for {$invitation->custom_domain}: {$e->getMessage()}");

                continue;
            }

            $txtRecords = array_map(fn($r) => trim($r['txt'] ?? '', '"\' '), $records ?: []);

            if (in_array($token, $txtRecords, true)) {
                $invitation->update(['domain_verified_at' => now()]);
                Cache::forget('domain_verification_token_' . $invitation->id);
                $this->info("Verified: {$invitation->custom_domain}");
                $verified++;
            } else {
                $this->warn("Not verified yet: {$invitation->custom_domain}");
            }
        }

        $this->info("Done. {$verified} domain(s) verified.");

        return self::SUCCESS;
    }
}
