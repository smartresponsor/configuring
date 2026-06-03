<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

final readonly class ConfigApplyResult
{
    /**
     * @param list<string>         $messages
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public string $status,
        public array $messages = [],
        public array $metadata = [],
    ) {
    }
}
