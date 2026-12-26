<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Device;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
  public function show(Request $request)
    {
        $user = $request->user();
        $userId = $user->getKey();

        // ---- Licencia ----
        $purchasedAt = $user->purchase_at ? Carbon::parse($user->purchase_at) : null;
        $expiresAt = $user->expired_at ? Carbon::parse($user->expired_at) : null;

        if ($expiresAt && $expiresAt->isPast()) {
            $licenseState = 'expired';
        } elseif ($user->license === 'inactive') {
            $licenseState = 'inactive';
        } elseif ($user->license === 'expired') {
            $licenseState = 'expired';
        } else {
            $licenseState = 'active';
        }

        $daysLeft = null;
        $progress = null;
        if ($expiresAt && $licenseState === 'active') {
            $daysLeft = max(0, (int) ceil(now()->diffInDays($expiresAt, false)));
        }
        if ($purchasedAt && $expiresAt && $expiresAt->gt($purchasedAt)) {
            $total = $expiresAt->getTimestamp() - $purchasedAt->getTimestamp();
            $elapsed = now()->getTimestamp() - $purchasedAt->getTimestamp();
            $progress = (int) max(0, min(100, round($elapsed / $total * 100)));
        }

        $license = [
            'state' => $licenseState,
            'label' => ['active' => 'Active', 'inactive' => 'Inactive', 'expired' => 'Expired'][$licenseState],
            'purchased' => $purchasedAt?->format('M j, Y'),
            'expires' => $expiresAt?->format('M j, Y'),
            'days_left' => $daysLeft,
            'expiring_soon' => $daysLeft !== null && $daysLeft <= 14,
            'progress' => $progress,
            'hwid' => $user->hwid ?: null,
        ];

        // ---- Créditos ----
        $balanceColumn = $this->balanceColumn();
        $balance = (float) ($user->{$balanceColumn} ?? 0);
        $cost = (int) config('mdm.enrollment_cost', 5);

        $credits = [
            'balance' => rtrim(rtrim(number_format($balance, 2, '.', ','), '0'), '.') ?: '0',
            'currency' => $user->currency ?: 'USD',
            'over_due' => (float) ($user->over_due ?? 0),
            'cost' => $cost,
            'qr_available' => $cost > 0 ? (int) floor($balance / $cost) : null,
        ];

        // ---- Uso ----
        $cut = now()->subMinutes(max(1, (int) config('mdm.online_minutes', 10)));

        $d = Device::query()
            ->where('user_id', $userId)
            ->selectRaw(
                'COUNT(*) AS total,
                 COALESCE(SUM(revoked_at IS NULL), 0) AS active,
                 COALESCE(SUM(revoked_at IS NULL AND last_seen_at >= ?), 0) AS online',
                [$cut]
            )
            ->first();

        $e = Enrollment::query()
            ->where('user_id', $userId)
            ->whereNotNull('imei')
            ->selectRaw(
                "COUNT(*) AS total,
                 COALESCE(SUM(status = 'active'), 0) AS ready,
                 COALESCE(SUM(status = 'used'), 0) AS enrolled"
            )
            ->first();

        $usage = [
            'devices' => (int) ($d->active ?? 0),
            'online' => (int) ($d->online ?? 0),
            'qr_ready' => (int) ($e->ready ?? 0),
            'enrolled' => (int) ($e->enrolled ?? 0),
        ];

        // ---- API (la clave nunca se envía completa a la vista) ----
        $apiKey = (string) ($user->api_key ?? '');
        $api = [
            'allowed' => (bool) $user->api_allow,
            'ips' => (string) ($user->api_ip ?? ''),
            'has_key' => $apiKey !== '',
            'masked' => $this->maskKey($apiKey),
        ];

        return view('user.profile', [
            'user' => $user,
            'initials' => $this->initials($user->name ?: $user->email),
            'license' => $license,
            'credits' => $credits,
            'usage' => $usage,
            'api' => $api,
            'twoFactor' => (bool) $user->google2fa_enabled,
            'lastLogin' => $user->last_login ? Carbon::parse($user->last_login) : null,
            'memberSince' => $user->created_at ? Carbon::parse($user->created_at) : null,
            'isAdmin' => (bool) $user->is_admin,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'theme_mode' => ['required', Rule::in(['light', 'dark'])],
        ], [
            'mobile.regex' => 'Enter a valid phone number.',
        ]);

        $request->user()->forceFill([
            'name' => trim($data['name']),
            'mobile' => isset($data['mobile']) && trim($data['mobile']) !== '' ? trim($data['mobile']) : null,
            'theme_mode' => $data['theme_mode'],
        ])->save();

        return redirect()->route('profile')->with('status', 'Profile updated.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        // Guarda el nuevo hash, mantiene esta sesión y cierra las demás.
        Auth::guard('web')->logoutOtherDevices($data['password']);

        Log::info('profile_password_changed', ['user_id' => $request->user()->getKey()]);

        return redirect()->route('profile')->with('status', 'Password updated. Other sessions were signed out.');
    }

    public function api(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('api', [
            'api_allow' => ['nullable', 'boolean'],
            'api_ip' => [
                'nullable', 'string', 'max:255',
                function ($attribute, $value, $fail) {
                    foreach ($this->splitIps((string) $value) as $ip) {
                        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
                            $fail("“{$ip}” is not a valid IP address.");

                            return;
                        }
                    }
                },
            ],
        ]);

        $user = $request->user();
        $allow = (bool) ($data['api_allow'] ?? false);
        $ips = $this->splitIps((string) ($data['api_ip'] ?? ''));

        $update = [
            'api_allow' => $allow,
            'api_ip' => $ips ? implode(',', $ips) : null,
        ];

        $flash = ['status' => 'API settings saved.'];

        // Al activar el acceso por primera vez, se crea la clave.
        if ($allow && empty($user->api_key)) {
            $key = $this->newApiKey();
            $update['api_key'] = $key;
            $flash['new_api_key'] = $key;
        }

        $user->forceFill($update)->save();

        return redirect()->route('profile')->with($flash);
    }

    public function regenerateApiKey(Request $request): RedirectResponse
    {
        $key = $this->newApiKey();

        $request->user()->forceFill(['api_key' => $key])->save();

        Log::warning('profile_api_key_regenerated', ['user_id' => $request->user()->getKey()]);

        return redirect()->route('profile')->with([
            'status' => 'New API key generated. The previous key no longer works.',
            'new_api_key' => $key,
        ]);
    }

    // ------------------------------------------------------------------

    private function newApiKey(): string
    {
        $groups = [];
        for ($i = 0; $i < 8; $i++) {
            $groups[] = Str::upper(Str::random(4));
        }

        return implode('-', $groups);
    }

    private function maskKey(string $key): ?string
    {
        if ($key === '') {
            return null;
        }
        if (strlen($key) <= 8) {
            return str_repeat('•', strlen($key));
        }

        return substr($key, 0, 4) . str_repeat('•', min(24, strlen($key) - 8)) . substr($key, -4);
    }

    /** @return string[] */
    private function splitIps(string $raw): array
    {
        $parts = preg_split('/[\s,;]+/', trim($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique($parts));
    }

    private function initials(string $text): string
    {
        $words = preg_split('/[\s@._-]+/', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $letters = array_map(fn ($w) => Str::upper(Str::substr($w, 0, 1)), array_slice($words, 0, 2));

        return implode('', $letters) ?: '?';
    }

    private function balanceColumn(): string
    {
        $column = (string) config('mdm.balance_column', 'balance');

        return preg_match('/^[a-zA-Z0-9_]+$/', $column) ? $column : 'balance';
    }
   

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
