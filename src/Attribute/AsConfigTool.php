<?php

declare(strict_types=1);

namespace App\Configuring\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class AsConfigTool
{
    public function __construct(
        public ?string $toolKey = null,
        public ?string $sectionKey = null,
    ) {
    }
}
