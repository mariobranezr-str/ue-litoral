<?php

namespace App\Actions\Fortify;

use App\Support\Demo;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;

/**
 * En modo demo, una cuenta que ya tenía el doble factor activado entra sin que se le pida.
 */
class RedirectIfTwoFactorUnlessDemo extends RedirectIfTwoFactorAuthenticatable
{
    public function handle($request, $next)
    {
        return Demo::enabled() ? $next($request) : parent::handle($request, $next);
    }
}
