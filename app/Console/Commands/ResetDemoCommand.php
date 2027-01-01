<?php

namespace App\Console\Commands;

use App\Models\SchoolProfile;
use App\Models\User;
use App\Support\Demo;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

class ResetDemoCommand extends Command
{
    protected $signature = 'demo:reset';

    protected $description = 'Borra todo y vuelve a cargar los datos de ejemplo (solo con APP_DEMO=true)';

    /**
     * Todo ocurre en una transacción: quien navega ve los datos anteriores hasta que los nuevos
     * están completos, y si algo falla la demo queda como estaba.
     */
    public function handle(PermissionRegistrar $permissions): int
    {
        if (! Demo::enabled()) {
            $this->error('La demo solo se reinicia con APP_DEMO=true.');

            return self::FAILURE;
        }

        if (! $this->mayErase()) {
            $this->error('No se borró nada: esta base no está marcada como demo.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($permissions) {
            $this->truncateAll();
            $permissions->forgetCachedPermissions();

            foreach ([DatabaseSeeder::class, DemoDataSeeder::class] as $seeder) {
                $this->callSilently('db:seed', ['--class' => $seeder, '--force' => true]);
            }

            SchoolProfile::query()->update(['is_demo' => true]);
        });

        $permissions->forgetCachedPermissions();
        $this->info('La demo quedó como nueva.');

        return self::SUCCESS;
    }

    /**
     * Una base con cuentas que no nació de este comando puede tener datos reales: hay que
     * confirmarlo a mano la primera vez. La tarea de cada noche no puede confirmar, y se niega.
     */
    private function mayErase(): bool
    {
        return SchoolProfile::query()->where('is_demo', true)->exists()
            || User::withTrashed()->doesntExist()
            || ($this->input->isInteractive() && $this->confirm(sprintf(
                'La base «%s» ya tiene %d cuentas y no está marcada como demo. ¿Borrar TODO su contenido?',
                DB::getDatabaseName(),
                User::withTrashed()->count(),
            )));
    }

    private function truncateAll(): void
    {
        $grammar = DB::connection()->getQueryGrammar();
        $tables = array_diff(
            Schema::getTableListing(DB::connection()->getConfig('search_path'), schemaQualified: false),
            [config('database.migrations.table')],
        );

        DB::statement(sprintf(
            'truncate table %s restart identity cascade',
            implode(', ', array_map($grammar->wrapTable(...), $tables)),
        ));
    }
}
