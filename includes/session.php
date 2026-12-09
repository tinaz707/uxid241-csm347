<?php //Harden the session cookie
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'secure' => false, // Local XAMPP HTTP only
    'samesite' => 'Lax',
]);

session_start();