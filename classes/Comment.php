<?php

class Comment
{
    public int $id;
    public int $postId;
    public string $authorName;
    public string $authorEmail;
    public string $content;
    public string $status;
    public string $createdAt;

    public ?string $postTitle = null;

    public static function fromRow(array $row): self
    {
        $c              = new self();
        $c->id          = (int) $row['id'];
        $c->postId      = (int) $row['post_id'];
        $c->authorName  = $row['author_name'];
        $c->authorEmail = $row['author_email'];
        $c->content     = $row['content'];
        $c->status      = $row['status'];
        $c->createdAt   = $row['created_at'];
        $c->postTitle   = $row['post_title'] ?? null;
        return $c;
    }

    public static function approvedForPost(int $postId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM comments WHERE post_id = :id AND status = 'approved' ORDER BY created_at ASC"
        );
        $stmt->execute([':id' => $postId]);
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function create(int $postId, string $name, string $email, string $content): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO comments (post_id, author_name, author_email, content)
             VALUES (:pid, :name, :email, :content)'
        );
        $stmt->execute([
            ':pid'     => $postId,
            ':name'    => $name,
            ':email'   => $email,
            ':content' => $content,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    /**
     * Comments visible to the given user.
     * Admins see everything. Authors see comments on their own posts only.
     */
    public static function visibleTo(User $user, ?string $statusFilter = null): array
    {
        $sql = "
            SELECT c.*, p.title AS post_title, p.user_id AS post_author
              FROM comments c
              JOIN posts p ON p.id = c.post_id
        ";
        $params = [];
        $where  = [];

        if (!$user->isAdmin) {
            $where[]        = 'p.user_id = :uid';
            $params[':uid'] = $user->id;
        }
        if ($statusFilter !== null && $statusFilter !== '') {
            $where[]      = 'c.status = :s';
            $params[':s'] = $statusFilter;
        }
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY c.created_at DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function setStatus(int $id, string $status): void
    {
        if (!in_array($status, ['pending', 'approved', 'spam'], true)) {
            throw new InvalidArgumentException('Unknown comment status: ' . $status);
        }
        $stmt = Database::connection()->prepare('UPDATE comments SET status = :s WHERE id = :id');
        $stmt->execute([':id' => $id, ':s' => $status]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM comments WHERE id = :id')->execute([':id' => $id]);
    }

    public static function pendingCountForUser(User $user): int
    {
        if ($user->isAdmin) {
            $stmt = Database::connection()->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'");
        } else {
            $stmt = Database::connection()->prepare(
                "SELECT COUNT(*) FROM comments c
                  JOIN posts p ON p.id = c.post_id
                 WHERE c.status = 'pending' AND p.user_id = :uid"
            );
            $stmt->execute([':uid' => $user->id]);
        }
        return (int) $stmt->fetchColumn();
    }
}
