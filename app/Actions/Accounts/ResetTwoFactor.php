<?php

namespace App\Actions\Accounts;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

/**
 * Para quien perdió el celular y sus códigos. También quita las passkeys, que podrían estar
 * en el dispositivo perdido. Quien lo tenga obligatorio deberá activarlo al volver a entrar.
 */
class ResetTwoFactor
{
    public function __construct(private readonly DisableTwoFactorAuthentication $disable) {}

    public function __invoke(User $user): void
    {
        DB::transaction(function () use ($user) {
            ($this->disable)($user);
            $user->passkeys()->delete();
        });
    }
}
