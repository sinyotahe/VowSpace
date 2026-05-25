<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class DomainVerificationController extends Controller
{
    public function initiate(Request $request, Invitation $invitation): RedirectResponse
    {
        $request->validate([
            'domain' => ['required', 'string', 'max:255', 'unique:invitations,custom_domain,' . $invitation->id],
        ]);

        $domain = $request->input('domain');
        $domain = strtolower(trim($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');

        $token = $invitation->id . '.' . md5($invitation->id . $invitation->slug . config('app.key'));

        $invitation->update([
            'custom_domain' => $domain,
            'domain_verified_at' => null,
        ]);

        Cache::put('domain_verification_token_' . $invitation->id, $token, now()->addDays(3));

        return back()->with([
            'domain_verification_token' => $token,
            'domain' => $domain,
            'message' => 'Domain saved. Add the TXT record below to verify ownership.',
        ]);
    }

    public function check(Request $request, Invitation $invitation): RedirectResponse
    {
        if (! $invitation->custom_domain) {
            throw ValidationException::withMessages(['domain' => 'No domain configured.']);
        }

        $token = Cache::get('domain_verification_token_' . $invitation->id);
        if (! $token) {
            return back()->withErrors(['domain' => 'Verification token expired. Please reconfigure the domain.']);
        }

        $records = $this->getTxtRecords($invitation->custom_domain);

        $verified = collect($records)->contains(function ($record) use ($token) {
            return trim($record, '"\' ') === $token;
        });

        if ($verified) {
            $invitation->update(['domain_verified_at' => now()]);
            Cache::forget('domain_verification_token_' . $invitation->id);

            return back()->with('message', 'Domain verified successfully!');
        }

        return back()->withErrors(['domain' => 'TXT record not found. Please add the record and try again.']);
    }

    public function remove(Request $request, Invitation $invitation): RedirectResponse
    {
        $invitation->update([
            'custom_domain' => null,
            'domain_verified_at' => null,
        ]);

        Cache::forget('domain_verification_token_' . $invitation->id);

        return back()->with('message', 'Custom domain removed.');
    }

    private function getTxtRecords(string $domain): array
    {
        try {
            $records = dns_get_record($domain, DNS_TXT);
            return array_map(fn($r) => $r['txt'] ?? '', $records ?: []);
        } catch (\Exception $e) {
            return [];
        }
    }
}
