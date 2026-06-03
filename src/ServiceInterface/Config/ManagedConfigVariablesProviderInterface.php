<?php

declare(strict_types=1);

namespace App\Configuring\ServiceInterface\Config;

use App\Configuring\Value\Config\ConfigVariable;

interface ManagedConfigVariablesProviderInterface
{
    /** @return iterable<ConfigVariable> */
    public function managedVariables(): iterable;
}
