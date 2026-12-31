<?php

namespace App\Console\Commands;

use App\Actions\Accounts\ResetTwoFactor;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ResetTwoFactorCommand extends Command
{
    protected $signature = 'account:reset-two-factor {username : Nombre de usuario de la cuenta} {--force : No pedir confirmación}';

    protected $description = 'Quita el doble factor y las passkeys de una cuenta que perdió su dispositivo';

    public function handle(ResetTwoFactor $resetTwoFactor): int
    {
        $user = User::query()->where('username', Str::lower((string) $this->argument('username')))->first();

        if ($user === null) {
            $this->error('No existe una cuenta con ese nombre de usuario.');

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm("¿Quitar el doble factor y las passkeys de {$user->name} ({$user->username})?")) {
            return self::FAILURE;
        }

        $resetTwoFactor($user);

        $this->info('Listo. La cuenta puede entrar solo con su contraseña.');

        return self::SUCCESS;
    }
}
