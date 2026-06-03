<?php

declare(strict_types=1);

namespace App\Configuring\Value\Config;

/**
 * Generic editable variable declared by a producer configuration tool.
 */
final readonly class ConfigVariable
{
    /**
     * @param array<string, mixed> $constraints
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public string $key,
        public ConfigVariableStorage $storage,
        public ConfigVariableType $type = ConfigVariableType::STRING,
        public ?string $label = null,
        public bool $required = false,
        public ?string $targetFile = null,
        public array $constraints = [],
        public array $metadata = [],
    ) {
    }

    public static function env(string $key, ConfigVariableType $type = ConfigVariableType::STRING): self
    {
        return new self($key, ConfigVariableStorage::ENV, $type);
    }

    public static function secret(string $key): self
    {
        return new self($key, ConfigVariableStorage::SECRET, ConfigVariableType::SECRET_REF);
    }

    public static function yaml(string $key, ?string $targetFile = null, ConfigVariableType $type = ConfigVariableType::STRING): self
    {
        return new self($key, ConfigVariableStorage::YAML, $type, targetFile: $targetFile);
    }

    public function withLabel(string $label): self
    {
        return new self($this->key, $this->storage, $this->type, $label, $this->required, $this->targetFile, $this->constraints, $this->metadata);
    }

    public function required(bool $required = true): self
    {
        return new self($this->key, $this->storage, $this->type, $this->label, $required, $this->targetFile, $this->constraints, $this->metadata);
    }

    /** @param array<string, mixed> $constraints */
    public function withConstraints(array $constraints): self
    {
        return new self($this->key, $this->storage, $this->type, $this->label, $this->required, $this->targetFile, $constraints, $this->metadata);
    }

    /** @param array<string, mixed> $metadata */
    public function withMetadata(array $metadata): self
    {
        return new self($this->key, $this->storage, $this->type, $this->label, $this->required, $this->targetFile, $this->constraints, $metadata);
    }

    /** @param list<string|int> $choices */
    public function withChoices(array $choices): self
    {
        return $this->withConstraints(array_replace($this->constraints, ['choices' => array_values($choices)]));
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'storage' => $this->storage->value,
            'type' => $this->type->value,
            'label' => $this->label,
            'required' => $this->required,
            'targetFile' => $this->targetFile,
            'constraints' => $this->constraints,
            'metadata' => $this->metadata,
        ];
    }
}
