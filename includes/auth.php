<?php
/*
This file controls login rules, administrator rules, and private pages.
The comments in this file use very easy English to explain the main steps.
*/

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;

    if ($loaded) {
        return $user;
    }

    $loaded = true;
    $userId = $_SESSION['user_id'] ?? null;

    if (!$userId || !db_is_configured()) {
        return null;
    }

    // This tries the database work and catches a problem safely.

    try {
        $statement = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $statement->execute([(int)$userId]);
        $record = $statement->fetch();

        if (!$record || !(bool)$record['is_active']) {
            unset($_SESSION['user_id']);
            return null;
        }

        $user = $record;
        return $user;
    } catch (Throwable $error) {
        return null;
    }
}


/*
This checks if a valid user is signed in.
*/
function is_logged_in(): bool
{
    return current_user() !== null;
}


/*
This checks if the signed-in user is an administrator.
*/
function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}


/*
This sends visitors to the login page when a private page is opened.
*/
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('info', 'Please log in to open that private page.');
        $_SESSION['after_login'] = $_SERVER['REQUEST_URI'] ?? url('profile.php');
        redirect('login.php');
    }

    $user = current_user();
    if ($user && (bool)$user['must_change_password'] && !page_is('change-password.php')) {
        set_flash('warning', 'Please choose a new private password before continuing.');
        redirect('change-password.php');
    }
}


/*
This blocks a page unless the signed-in user is an administrator.
*/
function require_admin(): void
{
    // This allows only signed-in users to continue.
    require_login();

    if (!is_admin()) {
        http_response_code(403);
        exit('You do not have permission to open this administrator page.');
    }
}


/*
This starts a safer session for the user after a successful login.
*/
function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}


/*
This removes the login information from the session.
*/
function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['theme']);
    session_regenerate_id(true);
}
