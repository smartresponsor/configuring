<?php

declare(strict_types=1);

namespace App\Configuring\ServiceInterface\Config;

/**
 * Optional contract for producer tools that can be driven by generic
 * managed-variable forms instead of producer-owned static Symfony FormTypes.
 */
interface ConfigVariableToolServiceInterface extends ManagedConfigVariablesProviderInterface
{
    /** @return array<string, mixed> keyed by ConfigVariable::key */
    public function loadVariableData(): array;

    /**
     * @param array<string, mixed> $variables keyed by ConfigVariable::key
     * @param array<string, mixed> $context
     *
     * @return array{status:string, messages:list<string>, masked_changes:array<string, string>, file_changes:array<int, array<string, mixed>>, secret_changes:array<int, array<string, mixed>>}
     */
    public function saveVariables(array $variables, array $context = []): array;

    /**
     * @param array<string, mixed> $variables keyed by ConfigVariable::key
     * @param array<string, mixed> $context
     *
     * @return array{status:string, messages:list<string>, masked_changes:array<string, string>, file_changes:array<int, array<string, mixed>>, secret_changes:array<int, array<string, mixed>>}
     */
    public function applyVariables(array $variables, array $context = []): array;
}
