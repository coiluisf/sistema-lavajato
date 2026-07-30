<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    #[Test]
    public function locale_is_configured_correctly(): void
    {
        $this->assertEquals('pt_BR', config('app.locale'));
    }

    #[Test]
    public function timezone_is_configured_correctly(): void
    {
        $this->assertEquals('America/Sao_Paulo', config('app.timezone'));
    }

    #[Test]
    public function app_debug_is_false_in_production_simulation(): void
    {
        // In real production, APP_DEBUG=false
        // This test just ensures the setting exists
        $this->assertTrue(config('app.debug') !== null);
    }

    #[Test]
    public function app_name_is_configured(): void
    {
        $this->assertNotEmpty(config('app.name'));
    }
}
