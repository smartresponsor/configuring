<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

/**
 * Backward-compatible descriptor for executable configuration tools.
 *
 * Dynamic form construction should gradually move to managedVariables(), but
 * this descriptor remains a neutral contract for existing producer services.
 */
final readonly class ConfigToolDescriptor
{
    /**
     * @param list<string>         $editableFields
     * @param list<string>         $sensitiveFields
     * @param list<string>         $readableFiles
     * @param list<string>         $writableFiles
     * @param array<string, mixed> $metadata
     * @param list<string>         $secretNames
     */
    public function __construct(
        public string $applicationCode,
        public string $toolCode,
        public string $label,
        public string $description,
        public string $formClass,
        public string $serviceClass,
        public string $requiredPermission,
        public array $editableFields = [],
        public array $sensitiveFields = [],
        public array $readableFiles = [],
        public array $writableFiles = [],
        public array $metadata = [],
        public array $secretNames = [],
        public string $applyStrategy = 'component_yaml',
    ) {
    }
}
