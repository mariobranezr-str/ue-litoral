<?php

namespace Tests\Feature;

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_shared_link_has_a_preview_without_javascript(): void
    {
        $this->seed(RoleSeeder::class);
        config(['app.url' => 'https://colegio.example/', 'app.name' => 'U.E. Litoral']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Inicio · U.E. Litoral</title>', false)
            ->assertSee('<meta property="og:image" content="https://colegio.example/og-image.jpg">', false)
            ->assertSee('<meta property="og:locale" content="es_BO">', false);

        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('og-image.jpg')) ?: [], 0, 2));
    }

    public function test_every_icon_of_the_manifest_exists(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.json')), true);

        foreach ($manifest['icons'] as $icon) {
            $size = getimagesize(public_path($icon['src'])) ?: [0, 0];
            $this->assertSame($icon['sizes'], "{$size[0]}x{$size[1]}");
        }
    }
}
