<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class SecurityController extends Controller
{
    /**
     * Show the user's security settings page.
     */
    public function edit(TwoFactorAuthenticationRequest $request): Response
    {
        $canManageTwoFactor = Features::canManageTwoFactorAuthentication() && $request->user()->allowsTwoFactor();
        $canManagePasskeys = Features::canManagePasskeys() && $request->user()->allowsPasskeys();

        $props = [
            'canManageTwoFactor' => $canManageTwoFactor,
            'twoFactorRequired' => $request->user()->requiresTwoFactor(),
            'canManagePasskeys' => $canManagePasskeys,
            'passkeys' => $canManagePasskeys
                ? $request->user()
                    ->passkeys()
                    ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
                    ->latest()
                    ->get()
                    ->map(fn ($passkey) => [
                        'id' => $passkey->id,
                        'name' => $passkey->name,
                        'authenticator' => $passkey->authenticator,
                        'created_at' => Format::date($passkey->created_at),
                        'last_used_at' => Format::date($passkey->last_used_at),
                    ])
                    ->values()
                    ->all()
                : [],
            'passwordRules' => $request->user()->passwordRule()->toPasswordRulesString(),
            'minimumLength' => $request->user()->minimumPasswordLength(),
        ];

        if ($canManageTwoFactor) {
            $request->ensureStateIsValid();

            $props['twoFactorEnabled'] = $request->user()->hasEnabledTwoFactorAuthentication();
            $props['requiresConfirmation'] = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }

        return Inertia::render('settings/security', $props);
    }

    /**
     * Update the user's password.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->changePassword($request->validated('password'));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('ui.security.updated')]);

        return back();
    }
}
