<?php

class Product
{
    public ?int $id = null;
    public int $categoryId;
    public int $brandId;
    public string $sku;
    public string $name;
    public string $slug;
    public float $price = 0.0;
    public ?float $salePrice = null;
    public int $quantity = 0;
    public ?string $image = null;
    public ?string $description = null;
    public int $isFeatured = 0;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(string $sku = '', string $name = '', string $slug = '')
    {
        $this->sku = $sku;
        $this->name = $name;
        $this->slug = $slug;
    }
}