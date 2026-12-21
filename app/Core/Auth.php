
<?php

require_once __DIR__ . '/Session.php';

class Auth
{
    public static function check(): bool
    {
        return Session::get('user_id') !== null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id_pengguna' => Session::get('user_id'),
            'nama' => Session::get('user_name'),
            'email' => Session::get('user_email'),
            'peran' => Session::get('user_role')
        ];
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public static function hasRole(string $role): bool
    {
        return Session::get('user_role') === $role;
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();

        if (!self::hasRole($role)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }
}
