<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';

// 1. Clear the data for the rest of this request.
$_SESSION = [];

// 2. Tell PHP to discard the server-side session.
session_destroy();

header('Location: index.php');
exit;
