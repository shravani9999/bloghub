<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function format_date(string $datetime): string
{
    return date('M j, Y', strtotime($datetime));
}

function reading_time(string $content): int
{
    $words = str_word_count(strip_tags($content));
    return max(1, (int) ceil($words / 200));
}

function excerpt(string $content, int $limit = 160): string
{
    $plain = trim(strip_tags($content));
    if (mb_strlen($plain) <= $limit) {
        return $plain;
    }
    return mb_substr($plain, 0, $limit) . '...';
}

function avatar_url(?string $avatar, string $email = ''): string
{
    if ($avatar) {
        return UPLOAD_URL . '/' . $avatar;
    }
    $hash = md5(strtolower(trim($email)));
    return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=80";
}

function handle_image_upload(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . $file['error'] . ').');
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Image must be 3 MB or smaller.');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime    = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG and WEBP images are allowed.');
    }

    $filename = uniqid('img_', true) . '.' . $allowed[$mime];
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $filename)) {
        throw new RuntimeException('Could not save the uploaded image.');
    }

    return $filename;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Invalid CSRF token. Please go back and try again.');
    }
}

/** Generate a unique slug from a title. */
function make_unique_slug(string $title, ?int $ignorePostId = null): string
{
    $base = slugify($title);
    if ($base === '') {
        $base = 'post';
    }

    $slug   = $base;
    $i      = 2;
    $stmt   = Database::connection()->prepare('SELECT id FROM posts WHERE slug = :s');

    while (true) {
        $stmt->execute([':s' => $slug]);
        $foundId = $stmt->fetchColumn();
        if ($foundId === false || ($ignorePostId !== null && (int) $foundId === $ignorePostId)) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}
