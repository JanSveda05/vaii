<?php

namespace App\Models;

use Framework\Core\Model;

class Build extends Model
{
    protected ?int $id = null;
    protected ?int $userId = null;
    protected ?string $name = null;
    protected ?string $priceTotal = '0.00';
    protected ?string $createdAt = null;

    protected static ?array $fillable = ['name'];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void { $this->id = $id; }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getPriceTotal(): ?string
    {
        return $this->priceTotal;
    }

    public function setPriceTotal(?string $priceTotal): void
    {
        $this->priceTotal = $priceTotal;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}