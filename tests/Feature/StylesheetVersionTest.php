<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// O endereço do CSS muda quando o ficheiro muda, para os browsers não ficarem com uma versão antiga em cache
class StylesheetVersionTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_stylesheet_link_carries_the_file_version(): void
    {
        $version = filemtime(public_path('css/equipshare.css'));

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('css/equipshare.css') . '?v=' . $version, false);
    }
}
