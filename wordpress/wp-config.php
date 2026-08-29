<?php
/**
 * Local WordPress config for LED Pro (Duplicator restore).
 */

define( 'DB_NAME', 'wordpress' );
define( 'DB_USER', 'wordpress' );
define( 'DB_PASSWORD', 'wordpress' );
define( 'DB_HOST', 'db' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'local-led-boards-auth-key-k9Qm2pLx7sVd4nHw' );
define( 'SECURE_AUTH_KEY',  'local-led-boards-secure-auth-r8Tc5yBn1mKq3z' );
define( 'LOGGED_IN_KEY',    'local-led-boards-logged-in-j6Wp9fHs2cXv8d' );
define( 'NONCE_KEY',        'local-led-boards-nonce-key-a4Ue7gYt1bNr5q' );
define( 'AUTH_SALT',        'local-led-boards-auth-salt-s3Di6oLp0xCw9m' );
define( 'SECURE_AUTH_SALT', 'local-led-boards-secure-salt-h2Fk8vZa5nTq7p' );
define( 'LOGGED_IN_SALT',   'local-led-boards-logged-salt-e1Bj4cWm9sYr6u' );
define( 'NONCE_SALT',       'local-led-boards-nonce-salt-i0Nx7dQa3pLf2k' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );

define( 'WP_HOME', 'http://localhost:8082' );
define( 'WP_SITEURL', 'http://localhost:8082' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
