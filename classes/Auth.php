<?php

/**
 * Session-backed authentication for authors and admins.
 */
class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $row = User::findByEmail($email);
        if (!$row || !$row['is_active']) {
            return false;
        }
        if (!password_verify($password, $row['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']     = (int) $row['id'];
        $_SESSION['user_name']   = $row['name'];
        $_SESSION['is_admin']    = (bool) $row['is_admin'];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return !empty($_SESSION['is_admin']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user(): ?User
    {
        $id = self::id();
        return $id !== null ? User::find($id) : null;
    }

    public static function require(): void
    {
        if (!self::check()) {
            flash('error', 'Please log in to continue.');
            redirect(url('login.php'));
        }
    }

    public static function requireAdmin(): void
    {
        self::require();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Forbidden - admin access required.');
        }
    }
}
