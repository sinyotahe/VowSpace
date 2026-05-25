<?php

namespace App\Jobs;

use App\Models\Invitation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class VerifyDomainDns implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(
        public Invitation $invitation
    ) {}

    public function handle(): void
    {
        if (! $invitation = $this->invitation) {
            return;
        }

        if (! $invitation->custom_domain || $invitation->domain_verified_at) {
            return;
        }

        $token = Cache::get('domain_verification_token_' . $invitation->id);
        if (! $token) {
            return;
        }

        try {
            $records = dns_get_record($invitation->custom_domain, DNS_TXT);
        } catch (\Exception $e) {
            return;
        }

        $txtRecords = array_map(fn($r) => trim($r['txt'] ?? '', '"\' '), $records ?: []);

        if (in_array($token, $txtRecords, true)) {
            $invitation->update(['domain_verified_at' => now()]);
            Cache::forget('domain_verification_token_' . $invitation->id);
        }
    }
}
