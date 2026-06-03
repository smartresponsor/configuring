<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

final readonly class ConfigChangeReview
{
    /**
     * @param list<string>         $messages
     * @param array<string, mixed> $changes
     */
    public function __construct(
        public string $status,
        public array $messages = [],
        public array $changes = [],
    ) {
    }
}
