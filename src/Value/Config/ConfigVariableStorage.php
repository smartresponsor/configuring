<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

enum ConfigVariableStorage: string
{
    case ENV = 'env';
    case SECRET = 'secret';
    case YAML = 'yaml';
    case PARAMETER = 'parameter';
    case FILE = 'file';
    case DATABASE = 'database';
    case RUNTIME = 'runtime';
}
