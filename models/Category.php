<?php

class Category
{
    public ?int $id = null;
    public string $name;
    public ?string $slug = null;
    public ?string $description = null;
    public ?string $image = null;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}