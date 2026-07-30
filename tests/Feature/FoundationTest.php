<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    #[Test]
    public function foundation_page_responds_with_success(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    #[Test]
    public function foundation_page_contains_title(): void
    {
        $response = $this->get('/');

        $response->assertSee('Sistema Lava Jato');
    }

    #[Test]
    public function foundation_page_displays_version(): void
    {
        $response = $this->get('/');

        $response->assertSee('0.1.0');
    }
}
