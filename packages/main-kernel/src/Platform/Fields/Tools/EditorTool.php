<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\Tools;

abstract class EditorTool
{
    protected string $class;
    protected string $key;
    protected array $config = [];
    protected ?array $toolbox = null;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    public function setToolbox(array $toolbox): self
    {
        $this->toolbox = $toolbox;
        return $this;
    }

    public function getToolbox(): array
    {
        return $this->toolbox;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function toArray(): array
    {
        return array_filter([
            'class'  => $this->class,
            'config' => $this->config,
            'toolbox' => $this->toolbox
        ]);
    }
}
