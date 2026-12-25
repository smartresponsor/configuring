<?php

declare(strict_types=1);

namespace App\Configuring\Tests\Value;

use App\Configuring\Value\Tool\ConfigurationToolDefinition;
use PHPUnit\Framework\TestCase;

final class ConfigurationToolDefinitionDefaultTest extends TestCase
{
    public function testEmptyInputsUseTheExistingDefaultAndNormalizationRules(): void
    {
        $definition = new ConfigurationToolDefinition(
            componentKey: '   ',
            componentToken: 'PRICING',
            toolSlug: '   ',
            serviceClass: 'App\\Pricing\\PriceConfigurationService',
            serviceShortName: 'PricingConfigurationService',
            label: 'Prices',
            checksum: '',
        );

        self::assertSame('pricing.unknown', $definition->toolKey());
        self::assertSame('PricingConfiguration', $definition->expectedServicePrefix());
        self::assertTrue($definition->isProducerSidePrefixed());
        self::assertTrue($definition->isOwnerSidePrefixed());
        self::assertSame(
            hash('sha256', "PRICING|   |App\\Pricing\\PriceConfigurationService|"),
            $definition->resolvedChecksum(),
        );
        self::assertSame(
            'producer://pricing/PricingConfigurationService.php',
            $definition->resolvedServiceFile(),
        );

        $explicit = new ConfigurationToolDefinition(
            componentKey: 'TAX',
            componentToken: 'Taxating',
            toolSlug: 'LaunchRate',
            serviceClass: 'App\\Taxating\\RateService',
            serviceShortName: 'RateService',
            label: 'Rates',
            serviceFile: 'producer://custom/RateService.php',
            checksum: 'abc',
        );

        self::assertSame('taxating.launch_rate', $explicit->toolKey());
        self::assertSame('TAXConfiguration', $explicit->expectedServicePrefix());
        self::assertFalse($explicit->isProducerSidePrefixed());
        self::assertSame('abc', $explicit->resolvedChecksum());
        self::assertSame('producer://custom/RateService.php', $explicit->resolvedServiceFile());
        self::assertSame('producer_configuration_tool', $explicit->kind);
        self::assertSame('service_tool.launch', $explicit->operationType);
    }
}
