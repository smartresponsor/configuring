<?php

declare(strict_types=1);

namespace App\Configuring\ServiceInterface\Tool;

use App\Configuring\Value\Tool\ConfigurationToolDefinition;

/**
 * Implemented by producer components that expose configurable tools.
 */
interface ConfigurationToolProviderInterface
{
    public function componentKey(): string;

    public function componentToken(): string;

    /** @return iterable<ConfigurationToolDefinition> */
    public function tools(): iterable;
}
