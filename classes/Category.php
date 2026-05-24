<?php

class Category
{
    public int $id;
    public string $name;
    public string $slug;

    public static function fromRow(array $row): self
    {
        $c       = new self();
        $c->id   = (int) $row['id'];
        $c->name = $row['name'];
        $c->slug = $row['slug'];
        return $c;
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM categories ORDER BY name');
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function findBySlug(string $slug): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE slug = :s');
        $stmt->execute([':s' => $slug]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function create(string $name): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (name, slug) VALUES (:name, :slug)'
        );
        $stmt->execute([':name' => $name, ':slug' => slugify($name)]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function rename(int $id, string $name): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE categories SET name = :name, slug = :slug WHERE id = :id'
        );
        $stmt->execute([':id' => $id, ':name' => $name, ':slug' => slugify($name)]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
