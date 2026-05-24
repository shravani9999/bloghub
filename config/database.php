<?php
/**
 * Database and site configuration. Defaults match a stock XAMPP install.
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'bloghub');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'BlogHub');
define('SITE_TAGLINE', 'Stories worth your time.');
define('BASE_URL', '/bloghub');

define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

define('POSTS_PER_PAGE', 6);
