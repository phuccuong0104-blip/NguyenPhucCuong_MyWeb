<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";

class CategoryDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $categories = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $category = new Category($row["name"]);
            $category->id = (int) $row["id"];
            $category->slug = $row["slug"];
            $category->description = $row["description"];
            $category->image = $row["image"];
            $category->status = (int) $row["status"];
            $category->createdAt = $row["created_at"];
            $category->updatedAt = $row["updated_at"];
            $categories[] = $category;
        }

        return $categories;
    }

    public function getById(int $id): ?Category
    {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $category = new Category($row["name"]);
        $category->id = (int) $row["id"];
        $category->slug = $row["slug"];
        $category->description = $row["description"];
        $category->image = $row["image"];
        $category->status = (int) $row["status"];
        $category->createdAt = $row["created_at"];
        $category->updatedAt = $row["updated_at"];

        return $category;
    }

    public function insert(Category $category): bool
    {
        $sql = "INSERT INTO categories (name, slug, description, image, status)
                VALUES (:name, :slug, :description, :image, :status)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "name" => $category->name,
            "slug" => $category->slug,
            "description" => $category->description,
            "image" => $category->image,
            "status" => $category->status,
        ]);
    }

    public function update(Category $category): bool
    {
        $sql = "UPDATE categories
                SET name = :name,
                    slug = :slug,
                    description = :description,
                    image = :image,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "id" => $category->id,
            "name" => $category->name,
            "slug" => $category->slug,
            "description" => $category->description,
            "image" => $category->image,
            "status" => $category->status,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->rowCount() > 0;
    }
}