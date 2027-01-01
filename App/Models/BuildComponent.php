<?php

namespace App\Models;

use Framework\Core\Model;

class BuildComponent extends Model
{
    protected static ?string $tableName = 'build_components';

    protected ?int $id = null;
    protected ?int $buildId = null;
    protected ?int $componentId = null;
    protected int $quantity = 1;

    protected static ?array $fillable = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getBuildId(): ?int
    {
        return $this->buildId;
    }

    public function setBuildId(?int $buildId): void
    {
        $this->buildId = $buildId;
    }

    public function getComponentId(): ?int
    {
        return $this->componentId;
    }

    public function setComponentId(?int $componentId): void
    {
        $this->componentId = $componentId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }
}