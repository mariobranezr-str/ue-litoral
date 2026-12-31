<?php

namespace Tests\Feature;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TranslationsTest extends TestCase
{
    public function test_the_interface_texts_reach_the_browser_in_spanish(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="es">', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/login')
                ->where('translations.login.submit', 'Ingresar'));
    }

    public function test_every_key_used_in_the_frontend_exists(): void
    {
        $groups = implode('|', array_keys(trans('ui')));
        $missing = [];
        $found = 0;

        foreach (File::allFiles(resource_path('js')) as $file) {
            if (preg_match('#^(actions|routes|wayfinder)/#', $file->getRelativePathname())) {
                continue;
            }

            preg_match_all("/['\"]((?:{$groups})\.[a-z_.]+)['\"]/", $file->getContents(), $matches);

            foreach ($matches[1] as $key) {
                $found++;

                if (! is_string(Arr::get(trans('ui'), $key))) {
                    $missing[] = "{$file->getRelativePathname()}: {$key}";
                }
            }
        }

        $this->assertGreaterThan(80, $found);
        $this->assertSame([], $missing);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function frameworkFiles(): array
    {
        return ['validation' => ['validation'], 'passwords' => ['passwords'], 'pagination' => ['pagination'], 'auth' => ['auth']];
    }

    #[DataProvider('frameworkFiles')]
    public function test_no_framework_message_is_left_in_english(string $file): void
    {
        $english = require base_path("vendor/laravel/framework/src/Illuminate/Translation/lang/en/{$file}.php");
        $expected = array_filter(
            array_keys(Arr::dot($english)),
            fn (string $key) => ! str_starts_with($key, 'custom') && $key !== 'attributes',
        );

        foreach ($expected as $key) {
            $this->assertTrue(Lang::hasForLocale("{$file}.{$key}", 'es'), "Falta {$file}.{$key} en lang/es");
        }
    }

    public function test_package_messages_and_error_pages_are_in_spanish(): void
    {
        $this->assertSame('El código de verificación no es correcto.', __('The provided two factor authentication code was invalid.'));

        $this->get('/no-existe')->assertNotFound()->assertInertia(fn (Assert $page) => $page
            ->component('error')
            ->where('status', 404)
            ->where('translations.errors.404_title', 'No encontramos esta página'));
    }
}
