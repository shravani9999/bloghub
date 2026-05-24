<?php

class User
{
    public int $id;
    public string $name;
    public string $email;
    public ?string $bio;
    public ?string $avatar;
    public bool $isAdmin;
    public bool $isActive;
    public string $createdAt;

    public static function fromRow(array $row): self
    {
        $u             = new self();
        $u->id         = (int) $row['id'];
        $u->name       = $row['name'];
        $u->email      = $row['email'];
        $u->bio        = $row['bio'] ?? null;
        $u->avatar     = $row['avatar'] ?? null;
        $u->isAdmin    = (bool) $row['is_admin'];
        $u->isActive   = (bool) $row['is_active'];
        $u->createdAt  = $row['created_at'];
        return $u;
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = :e');
        $stmt->execute([':e' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM users ORDER BY created_at DESC');
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function create(string $name, string $email, string $password, bool $isAdmin = false): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (name, email, password_hash, is_admin)
             VALUES (:name, :email, :hash, :admin)'
        );
        $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':hash'  => $hash,
            ':admin' => $isAdmin ? 1 : 0,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function updateProfile(int $id, array $data): void
    {
        $sql    = 'UPDATE users SET name = :name, bio = :bio';
        $params = [':name' => $data['name'], ':bio' => $data['bio'] ?? null, ':id' => $id];

        if (!empty($data['avatar'])) {
            $sql              .= ', avatar = :avatar';
            $params[':avatar'] = $data['avatar'];
        }
        if (!empty($data['password'])) {
            $sql                    .= ', password_hash = :hash';
            $params[':hash']         = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = :id';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
    }

    public static function setAdmin(int $id, bool $isAdmin): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET is_admin = :a WHERE id = :id');
        $stmt->execute([':id' => $id, ':a' => $isAdmin ? 1 : 0]);
    }

    public static function setActive(int $id, bool $isActive): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET is_active = :a WHERE id = :id');
        $stmt->execute([':id' => $id, ':a' => $isActive ? 1 : 0]);
    }
}
