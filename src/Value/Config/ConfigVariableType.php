<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

enum ConfigVariableType: string
{
    case BOOL = 'bool';
    case STRING = 'string';
    case INT = 'int';
    case FLOAT = 'float';
    case ENUM = 'enum';
    case LIST = 'list';
    case MAP = 'map';
    case SECRET_REF = 'secret_ref';
    case PATH = 'path';
    case FQCN = 'fqcn';
    case SERVICE_ID = 'service_id';
    case URL = 'url';
    case EMAIL = 'email';
    case JSON = 'json';
    case YAML = 'yaml';
}
