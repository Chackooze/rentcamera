<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Rules\RealEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Http, Log, Validator};
use Illuminate\Support\Str;

// Login/daftar lewat Auth0 (Authorization Code Flow). Tanpa paket tambahan.
class Auth0Controller extends Controller {
    private function domain(): string { return rtrim(preg_replace('#^https?://#', '', (string) config('auth0.domain')), '/'); }
    private function configured(): bool { return config('auth0.domain') && config('auth0.client_id') && config('auth0.client_secret'); }
    private function fail(string $msg) { return redirect()->route('login')->withErrors(['auth0' => $msg]); }

    public function redirect(Request $r) {
        if (! $this->configured()) return $this->fail('Auth0 belum dikonfigurasi (AUTH0_DOMAIN, AUTH0_CLIENT_ID, AUTH0_CLIENT_SECRET di .env).');
        $state = Str::random(40);
        session(['auth0_state' => $state]);
        $q = ['response_type' => 'code', 'client_id' => config('auth0.client_id'), 'redirect_uri' => route('auth0.callback'),
            'scope' => 'openid profile email', 'state' => $state];
        if ($r->query('mode') === 'signup') $q['screen_hint'] = 'signup';
        return redirect()->away('https://' . $this->domain() . '/authorize?' . http_build_query($q));
    }

    public function callback(Request $r) {
        if ($r->filled('error')) return $this->fail((string) $r->query('error_description', 'Login dibatalkan.'));
        $state = session()->pull('auth0_state');
        if (! $state || ! hash_equals($state, (string) $r->query('state'))) return $this->fail('Sesi login tidak valid. Silakan coba lagi.');
        if (! $r->filled('code')) return $this->fail('Kode otorisasi tidak ditemukan.');

        try {
            $t = Http::asForm()->timeout(20)->post('https://' . $this->domain() . '/oauth/token', [
                'grant_type' => 'authorization_code', 'client_id' => config('auth0.client_id'),
                'client_secret' => config('auth0.client_secret'), 'code' => $r->query('code'), 'redirect_uri' => route('auth0.callback')]);
            if (! $t->successful()) {
                Log::error('Auth0 token gagal', ['http' => $t->status(), 'body' => $t->body()]);
                return $this->fail('Gagal masuk lewat Auth0: ' . ($t->json('error_description') ?: 'HTTP ' . $t->status()));
            }
            $u = Http::withToken((string) $t->json('access_token'))->timeout(20)->get('https://' . $this->domain() . '/userinfo');
        } catch (\Throwable $e) {
            report($e);
            return $this->fail('Tidak bisa terhubung ke Auth0. Coba lagi.');
        }
        if (! $u->successful()) return $this->fail('Gagal mengambil data akun dari Auth0 (HTTP ' . $u->status() . ').');

        $p = $u->json();
        $email = strtolower(trim((string) ($p['email'] ?? '')));
        if ($email === '') return $this->fail('Auth0 tidak mengirim alamat email. Gunakan akun yang memiliki email.');
        if (empty($p['email_verified'])) return $this->fail('Email belum terverifikasi. Buka inbox Anda, klik link verifikasi dari Auth0, lalu masuk lagi.');
        $check = Validator::make(['email' => $email], ['email' => ['email:rfc,dns', new RealEmail]]);
        if ($check->fails()) return $this->fail($check->errors()->first());

        $user = User::where('email', $email)->first();
        if (! $user) {
            $name = (string) ($p['name'] ?? '');
            $user = new User(['name' => ($name === '' || str_contains($name, '@')) ? Str::before($email, '@') : $name,
                'email' => $email, 'password' => Str::random(40)]);   // role default 'user'
        }
        if (! $user->email_verified_at) $user->email_verified_at = now();
        $user->save();

        Auth::login($user, true);
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        if (! $this->configured()) return redirect('/');
        return redirect()->away('https://' . $this->domain() . '/v2/logout?' . http_build_query(['client_id' => config('auth0.client_id'), 'returnTo' => url('/')]));
    }
}
