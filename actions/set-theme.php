<?php
/*
This action saves the selected website theme for the visitor or signed-in user.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// This action must come from a submitted form.
require_post();
// This checks the hidden form security token.
verify_csrf();

$theme = $_POST['theme'] ?? 'regular';
$allowed = ['regular', 'cozy', 'night'];
if (!in_array($theme, $allowed, true)) {
    $theme = 'regular';
}

$_SESSION['theme'] = $theme;
setcookie('tinyroom_theme', $theme, [
    'expires' => time() + 31536000,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$user = current_user();
if ($user && db_is_configured()) {
    $statement = db()->prepare('UPDATE users SET preferred_theme = ? WHERE id = ?');
    $statement->execute([$theme, (int)$user['id']]);
}

$return = safe_return_path('index.php');
header('Location: ' . (str_starts_with($return, 'TinyRoom_Store/') ? '/' . $return : url($return)));
exit;
