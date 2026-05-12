<?php

class Auth
{
    /**
     * Login staff or admin
     * @param array $user User data from DB (id, name, role, etc)
     */
    public static function login(array $user): void
    {
        Session::set('user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ]);
    }

    /**
     * Logout staff or admin
     */
    public static function logout()
    {
        Session::destroy();
    }

    /**
     * Check if staff or admin is admin
     */
    public static function isAdmin(): bool
    {
        $user = self::user();

    return $user && in_array($user['role'], ['admin', 'staff']);
    }

    /**
     * Check if staff or admin has one of roles
     */
    public static function hasRole(array $roles): bool
    {
        $user = self::user();

        return $user && in_array($user['role'], $roles);
    }

    public static function role()
    {
        return self::user()['role'] ?? null;
    }

    /**
     * Require login
     */
    public static function requireLogin()
    {
        if (!self::check()) {
            Flash::set('error', 'Please login first');
            header('Location: /login');
            exit;
        }
    }

    /**
     * Require admin role
     */
    public static function requireAdmin()
    {
        if (!self::isAdmin()) {
            Flash::set('error', 'Admin access only');
            header('Location: /admin/dashboard');
            exit;
        }
    }




}