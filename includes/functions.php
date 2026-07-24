<?php
/*
This file has small helper functions used by many pages.
The comments in this file use very easy English to explain the main steps.
*/

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


/*
This creates a correct website URL from a short file path.
*/
function url(string $path = ''): string
{
    $base = rtrim(APP_BASE_PATH, '/');
    return $base . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}


/*
This sends the browser to another page and stops the current file.
*/
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}


/*
This formats a number as a Canadian dollar price.
*/
function money(float $amount): string
{
    return '$' . number_format($amount, 2) . ' CAD';
}


/*
This checks if the real database password was added.
*/
function db_is_configured(): bool
{
    return defined('DB_PASS')
        && DB_PASS !== ''
        && DB_PASS !== 'PUT_YOUR_DATABASE_PASSWORD_HERE';
}


/*
This creates or returns the private form security token.
*/
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}


/*
This creates the hidden security field used inside forms.
*/
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}


/*
This checks that a submitted form came from this website.
*/
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('The form expired. Please go back, refresh the page, and try again.');
    }
}


/*
This saves a one-time message for the next page.
*/
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}


/*
This reads one-time messages and removes them from the session.
*/
function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}


/*
This safely returns an older form value.
*/
function old(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}


/*
This saves submitted form values for another page load.
*/
function save_old(array $input): void
{
    $_SESSION['old'] = $input;
}


/*
This removes older form values from the session.
*/
function clear_old(): void
{
    unset($_SESSION['old']);
}


/*
This returns the HTML word selected when two values match.
*/
function selected(string|int $value, string|int|null $current): string
{
    return (string)$value === (string)$current ? ' selected' : '';
}


/*
This returns the HTML word checked when a condition is true.
*/
function checked(bool $condition): string
{
    return $condition ? ' checked' : '';
}


/*
This reads one website setting from MySQL.
*/
function get_setting(string $key, string $default = ''): string
{
    static $settings = [];

    if (array_key_exists($key, $settings)) {
        return $settings[$key];
    }

    // This tries the database work and catches a problem safely.

    try {
        $statement = db()->prepare(
            'SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1'
        );
        $statement->execute([$key]);
        $value = $statement->fetchColumn();
        $settings[$key] = $value === false ? $default : (string)$value;
    } catch (Throwable $error) {
        $settings[$key] = $default;
    }

    return $settings[$key];
}


/*
This creates or updates one website setting in MySQL.
*/
function set_setting(string $key, string $value): void
{
    $statement = db()->prepare(
        'INSERT INTO site_settings (setting_key, setting_value)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $statement->execute([$key, $value]);
}


/*
This chooses the correct theme for the current visitor.
*/
function current_theme(): string
{
    $allowed = ['regular', 'cozy', 'night'];

    if (!empty($_SESSION['theme']) && in_array($_SESSION['theme'], $allowed, true)) {
        return $_SESSION['theme'];
    }

    $user = current_user();
    if ($user && in_array($user['preferred_theme'], $allowed, true)) {
        return $user['preferred_theme'];
    }

    $cookie = $_COOKIE['tinyroom_theme'] ?? '';
    if (in_array($cookie, $allowed, true)) {
        return $cookie;
    }

    $default = get_setting('default_theme', 'regular');
    return in_array($default, $allowed, true) ? $default : 'regular';
}


/*
This checks the name of the current PHP page.
*/
function page_is(string $file): bool
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '') === $file;
}


/*
This chooses a CSS class for an order status.
*/
function order_status_class(string $status): string
{
    return match ($status) {
        'Delivered' => 'status-success',
        'Cancelled' => 'status-error',
        'Shipped' => 'status-info',
        'Confirmed', 'Preparing' => 'status-warning',
        default => 'status-neutral',
    };
}


/*
This checks a return path so it cannot leave this website.
*/
function safe_return_path(string $fallback = 'index.php'): string
{
    $path = $_POST['return_to'] ?? $_GET['return_to'] ?? $fallback;
    if (!is_string($path) || str_contains($path, '://') || str_starts_with($path, '//')) {
        return $fallback;
    }
    return ltrim($path, '/');
}


/*
This stops the action when it was not opened by a submitted form.
*/
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('This action only accepts a submitted form.');
    }
}


/*
This returns a safe database error message for the user.
*/
function database_message(Throwable $error): string
{
    if (APP_DEBUG) {
        return $error->getMessage();
    }

    return 'The database is not ready. Please follow INSTALLATION.md and check config/config.php.';
}
