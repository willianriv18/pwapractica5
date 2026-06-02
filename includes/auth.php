<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function currentUser()
{
    return $_SESSION['user'] ?? null;
}

function requireLogin()
{
    if (!currentUser()) {
        header('Location: login.php');
        exit;
    }
}

function isRole($role)
{
    $user = currentUser();
    return $user && $user['role_name'] === $role;
}

function requireRole($roles)
{
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    $user = currentUser();
    if (!$user || !in_array($user['role_name'], $roles, true)) {
        header('Location: dashboard.php');
        exit;
    }
}

function login($email, $password)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT u.id, u.username, u.email, u.password, r.name AS role_name, r.id AS role_id FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        // En un sistema real use password_verify.
        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function flash($name, $message = null)
{
    if ($message === null) {
        if (!empty($_SESSION['flash'][$name])) {
            $msg = $_SESSION['flash'][$name];
            unset($_SESSION['flash'][$name]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$name] = $message;
}
