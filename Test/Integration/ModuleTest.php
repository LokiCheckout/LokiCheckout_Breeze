<?php declare(strict_types=1);

namespace LokiCheckout\Breeze\Test\Integration;

use Magento\Framework\Module\ModuleList;
use PHPUnit\Framework\TestCase;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsEnabled;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsRegistered;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsRegisteredForReal;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\GetObjectManager;

class ModuleTest extends TestCase
{
    use AssertModuleIsRegistered;
    use AssertModuleIsRegisteredForReal;
    use AssertModuleIsEnabled;
    use GetObjectManager;

    private const REQUIRED_MODULES = [
        'LokiCheckout_Core',
        'LokiCheckout_Luma',
        'Loki_Components',
    ];

    public function testIfModuleIsEnabled(): void
    {
        $this->assertModuleIsRegistered('LokiCheckout_Breeze');
        $this->assertModuleIsRegisteredForReal('LokiCheckout_Breeze');
        $this->assertModuleIsEnabled('LokiCheckout_Breeze');
    }

    public function testIfRequiredModulesAreEnabled(): void
    {
        foreach (self::REQUIRED_MODULES as $moduleName) {
            $this->assertModuleIsRegistered($moduleName);
            $this->assertModuleIsEnabled($moduleName);
        }
    }

    public function testIfModuleIsLoadedAfterRequiredModules(): void
    {
        $moduleList = $this->getObjectManager()->get(ModuleList::class);
        $this->assertInstanceOf(ModuleList::class, $moduleList);
        $moduleNames = $moduleList->getNames();
        $modulePosition = array_search('LokiCheckout_Breeze', $moduleNames, true);
        $this->assertIsInt($modulePosition);

        foreach (self::REQUIRED_MODULES as $moduleName) {
            $requiredPosition = array_search($moduleName, $moduleNames, true);
            $this->assertIsInt($requiredPosition, $moduleName . ' is not in the module list');
            $this->assertLessThan(
                $modulePosition,
                $requiredPosition,
                $moduleName . ' should be loaded before LokiCheckout_Breeze'
            );
        }
    }
}
