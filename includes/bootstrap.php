<?php
/*
This file starts the session and loads the common configuration, database, and helper files.
The comments in this file use very easy English to explain the main steps.
*/

define('APP_ROOT', dirname(__DIR__));
// This loads the common project setup before the page continues.
require_once APP_ROOT . '/config/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('tinyroom_store_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

// This loads the common project setup before the page continues.

require_once APP_ROOT . '/includes/database.php';
// This loads the common project setup before the page continues.
require_once APP_ROOT . '/includes/functions.php';
// This loads the common project setup before the page continues.
require_once APP_ROOT . '/includes/auth.php';
// This loads the common project setup before the page continues.
require_once APP_ROOT . '/includes/cart-functions.php';
