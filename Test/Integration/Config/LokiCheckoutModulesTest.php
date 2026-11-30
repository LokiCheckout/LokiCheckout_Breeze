<?php declare(strict_types=1);

namespace LokiCheckout\Breeze\Test\Integration\Config;

use LokiCheckout\Core\Config\LokiCheckoutModules;
use PHPUnit\Framework\TestCase;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\GetObjectManager;

class LokiCheckoutModulesTest extends TestCase
{
    use GetObjectManager;

    public function testModuleIsRegisteredViaDiConfiguration(): void
    {
        $lokiCheckoutModules = $this->getObjectManager()->create(LokiCheckoutModules::class);
        $this->assertInstanceOf(LokiCheckoutModules::class, $lokiCheckoutModules);

        $this->assertTrue($lokiCheckoutModules->hasModule('LokiCheckout_Breeze'));
    }

    public function testModuleIsListedAsActiveLokiCheckoutModule(): void
    {
        $lokiCheckoutModules = $this->getObjectManager()->create(LokiCheckoutModules::class);
        $this->assertInstanceOf(LokiCheckoutModules::class, $lokiCheckoutModules);

        $this->assertContains('LokiCheckout_Breeze', $lokiCheckoutModules->getModules());
        $this->assertContains('LokiCheckout_Breeze', $lokiCheckoutModules->getActiveModules());
    }
}
