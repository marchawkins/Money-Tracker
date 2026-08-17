<?php
define('DB_HOST',    'localhost');
define('DB_NAME',    'your_database_name');
define('DB_USER',    'your_database_user');
define('DB_PASS',    'your_database_password');
define('DB_CHARSET', 'utf8mb4');

define('APP_URL',        'https://yourdomain.com');
define('MAIL_FROM',      'noreply@yourdomain.com');
define('MAIL_FROM_NAME', 'Money');

// Diane (read-only assistant) access — leave both undefined to disable entirely.
// Generate a token with: openssl rand -hex 32
// DIANE_USER_ID is whichever users.id row Diane should read on your behalf.
// define('DIANE_API_TOKEN', 'replace-with-generated-token');
// define('DIANE_USER_ID', 1);
