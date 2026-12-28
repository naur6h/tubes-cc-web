<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

clear_auth_cookie();
header('Location: index.php?status=logged_out');
exit;
