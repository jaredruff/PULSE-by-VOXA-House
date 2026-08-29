<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Switches the site mail configuration from php (built-in mail()) to Resend,
 * and updates the sender address to pulse@bdrt.net — a domain that is
 * verified in the configured Resend account and allows real email delivery.
 *
 * Background:
 *  - The RESEND_KEY secret and services.resend.key config were already in place.
 *  - App\Notify\Email::sendResendMail() was already implemented.
 *  - The PASS_RESET_CODE notification template (used by both user and admin
 *    password-reset flows) already had email_status = 1.
 *  - The only blockers were: (1) mail_config still said "php" instead of
 *    "resend", and (2) email_from used @gmail.com which Resend rejects as an
 *    unverified sending domain.
 *  - bdrt.net is verified in Resend; voxahouse.com is not.
 *
 * Idempotent: safe to re-run; only touches mail_config and email_from when
 * the current value matches the "before" state.
 */
return new class extends Migration
{
    public function up(): void
    {
        $gs = DB::table('general_settings')->first();
        if (! $gs) {
            return;
        }

        $updates = [];

        // Switch mail provider from php to resend
        $mailConfig = json_decode($gs->mail_config, true) ?? [];
        if (($mailConfig['name'] ?? '') !== 'resend') {
            $mailConfig['name'] = 'resend';
            $updates['mail_config'] = json_encode($mailConfig);
        }

        // Update sender address to the verified Resend domain
        if (in_array($gs->email_from, ['pulsebyvoxahouse@gmail.com', 'pulse@voxahouse.com'], true)) {
            $updates['email_from'] = 'pulse@bdrt.net';
        }

        if ($updates) {
            DB::table('general_settings')->where('id', $gs->id)->update($updates);
        }
    }

    public function down(): void
    {
        $gs = DB::table('general_settings')->first();
        if (! $gs) {
            return;
        }

        $updates = [];

        $mailConfig = json_decode($gs->mail_config, true) ?? [];
        if (($mailConfig['name'] ?? '') === 'resend') {
            $mailConfig['name'] = 'php';
            $updates['mail_config'] = json_encode($mailConfig);
        }

        if ($gs->email_from === 'pulse@bdrt.net') {
            $updates['email_from'] = 'pulsebyvoxahouse@gmail.com';
        }

        if ($updates) {
            DB::table('general_settings')->where('id', $gs->id)->update($updates);
        }
    }
};
