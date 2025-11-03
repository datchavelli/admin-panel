<?php
namespace AdminPanel\Core;

class Auth
{
    public static function check()
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . $GLOBALS['config']['base_path'] . '/login');
            exit;
        }
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }
}
