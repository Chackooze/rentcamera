<?php
namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

// Menolak email sementara/sekali pakai dan domain contoh. Tambahkan domain lain ke daftar bila perlu.
class RealEmail implements ValidationRule {
    const BLOCKED = [
        'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'guerrillamail.org', 'sharklasers.com', '10minutemail.com',
        '10minutemail.net', 'tempmail.com', 'temp-mail.org', 'temp-mail.io', 'tempmail.net', 'yopmail.com', 'yopmail.net',
        'trashmail.com', 'getnada.com', 'throwawaymail.com', 'maildrop.cc', 'dispostable.com', 'fakeinbox.com', 'mailnesia.com',
        'moakt.com', 'tempail.com', 'emailondeck.com', 'mohmal.com', 'mytemp.email', 'burnermail.io', 'spamgourmet.com',
        'mintemail.com', 'fakemail.net', 'mailcatch.com', 'tmpmail.org', 'discard.email', 'example.com', 'example.org',
        'example.net', 'test.com', 'test.test',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void {
        $domain = strtolower(Str::after((string) $value, '@'));
        foreach (self::BLOCKED as $b) {
            if ($domain === $b || str_ends_with($domain, '.' . $b)) {
                $fail('Gunakan email pribadi atau resmi yang aktif, bukan email sementara atau contoh.');
                return;
            }
        }
    }
}
