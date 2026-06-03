<?php

declare(strict_types=1);

namespace App\Configuring\ServiceInterface\Config;

use App\Configuring\Value\Config\ConfigToolDescriptor;

interface ConfigToolServiceInterface
{
    public function descriptor(): ConfigToolDescriptor;

    public function loadData(): object;

    /**
     * @param array<string, mixed> $context
     *
     * @return array{status:string, messages:list<string>, masked_changes:array<string, string>, file_changes:array<int, array<string, mixed>>, secret_changes:array<int, array<string, mixed>>}
     */
    public function save(object $data, array $context = []): array;

    /**
     * @param array<string, mixed> $context
     *
     * @return array{status:string, messages:list<string>, masked_changes:array<string, string>, file_changes:array<int, array<string, mixed>>, secret_changes:array<int, array<string, mixed>>}
     */
    public function apply(object $data, array $context = []): array;
}
