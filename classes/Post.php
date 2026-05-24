<?php

class Post
{
    public int $id;
    public int $userId;
    public ?int $categoryId;
    public string $title;
    public string $slug;
    public ?string $excerpt;
    public string $content;
    public ?string $featuredImage;
    public string $status;
    public ?string $publishedAt;
    public string $createdAt;
    public string $updatedAt;

    public ?string $authorName    = null;
    public ?string $categoryName  = null;
    public ?string $categorySlug  = null;
    public ?int    $commentCount  = null;

    public static function fromRow(array $row): self
    {
        $p                = new self();
        $p->id            = (int) $row['id'];
        $p->userId        = (int) $row['user_id'];
        $p->categoryId    = isset($row['category_id']) ? (int) $row['category_id'] : null;
        $p->title         = $row['title'];
        $p->slug          = $row['slug'];
        $p->excerpt       = $row['excerpt'] ?? null;
        $p->content       = $row['content'];
        $p->featuredImage = $row['featured_image'] ?? null;
        $p->status        = $row['status'];
        $p->publishedAt   = $row['published_at'] ?? null;
        $p->createdAt     = $row['created_at'];
        $p->updatedAt     = $row['updated_at'];

        $p->authorName    = $row['author_name']    ?? null;
        $p->categoryName  = $row['category_name']  ?? null;
        $p->categorySlug  = $row['category_slug']  ?? null;
        $p->commentCount  = isset($row['comment_count']) ? (int) $row['comment_count'] : null;

        return $p;
    }

    /**
     * Returns ['posts' => Post[], 'total' => int] for a paginated public listing.
     */
    public static function paginatePublished(int $page, ?string $search = null, ?int $categoryId = null, ?int $authorId = null): array
    {
        $page    = max(1, $page);
        $offset  = ($page - 1) * POSTS_PER_PAGE;
        $where   = ['p.status = :pub'];
        $params  = [':pub' => 'published'];

        if ($search !== null && $search !== '') {
            $where[]      = '(p.title LIKE :q OR p.content LIKE :q)';
            $params[':q'] = '%' . $search . '%';
        }
        if ($categoryId !== null) {
            $where[]        = 'p.category_id = :cat';
            $params[':cat'] = $categoryId;
        }
        if ($authorId !== null) {
            $where[]        = 'p.user_id = :uid';
            $params[':uid'] = $authorId;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $countStmt = Database::connection()->prepare("SELECT COUNT(*) FROM posts p $whereSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') AS comment_count
              FROM posts p
              JOIN users u ON u.id = p.user_id
              LEFT JOIN categories c ON c.id = p.category_id
              $whereSql
             ORDER BY p.published_at DESC
             LIMIT $offset, " . POSTS_PER_PAGE;

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $posts = array_map([self::class, 'fromRow'], $stmt->fetchAll());

        return ['posts' => $posts, 'total' => $total];
    }

    public static function findPublishedBySlug(string $slug): ?self
    {
        $sql = "
            SELECT p.*, u.name AS author_name, c.name AS category_name, c.slug AS category_slug
              FROM posts p
              JOIN users u ON u.id = p.user_id
              LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug AND p.status = 'published'
        ";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM posts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function forUser(int $userId, ?string $statusFilter = null): array
    {
        $sql    = 'SELECT * FROM posts WHERE user_id = :uid';
        $params = [':uid' => $userId];
        if ($statusFilter !== null) {
            $sql              .= ' AND status = :s';
            $params[':s']      = $statusFilter;
        }
        $sql .= ' ORDER BY created_at DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function allForAdmin(): array
    {
        $sql = "
            SELECT p.*, u.name AS author_name
              FROM posts p
              JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC
        ";
        $stmt = Database::connection()->query($sql);
        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function create(array $data): int
    {
        $sql = 'INSERT INTO posts
                  (user_id, category_id, title, slug, excerpt, content, featured_image, status, published_at)
                VALUES
                  (:uid, :cat, :title, :slug, :excerpt, :content, :img, :status, :pub_at)';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':uid'     => $data['user_id'],
            ':cat'     => $data['category_id'] ?? null,
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'] ?? null,
            ':content' => $data['content'],
            ':img'     => $data['featured_image'] ?? null,
            ':status'  => $data['status'],
            ':pub_at'  => $data['status'] === 'published' ? date('Y-m-d H:i:s') : null,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $sql = 'UPDATE posts SET
                    category_id    = :cat,
                    title          = :title,
                    slug           = :slug,
                    excerpt        = :excerpt,
                    content        = :content,
                    status         = :status'
            . (isset($data['featured_image']) ? ', featured_image = :img' : '')
            . ' WHERE id = :id';

        $params = [
            ':id'      => $id,
            ':cat'     => $data['category_id'] ?? null,
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'] ?? null,
            ':content' => $data['content'],
            ':status'  => $data['status'],
        ];
        if (isset($data['featured_image'])) {
            $params[':img'] = $data['featured_image'];
        }

        Database::connection()->prepare($sql)->execute($params);

        if ($data['status'] === 'published') {
            $check = Database::connection()->prepare('SELECT published_at FROM posts WHERE id = :id');
            $check->execute([':id' => $id]);
            if ($check->fetchColumn() === null) {
                Database::connection()->prepare('UPDATE posts SET published_at = NOW() WHERE id = :id')
                    ->execute([':id' => $id]);
            }
        }
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM posts WHERE id = :id')->execute([':id' => $id]);
    }

    public static function isOwnedBy(int $postId, int $userId): bool
    {
        $stmt = Database::connection()->prepare('SELECT user_id FROM posts WHERE id = :id');
        $stmt->execute([':id' => $postId]);
        return ((int) $stmt->fetchColumn()) === $userId;
    }
}
