<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'pecrna' );

/** Database username */
define( 'DB_USER', 'sofia' );

/** Database password */
define( 'DB_PASSWORD', '2008/20/04gH22' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         ',^+zb4 P.o6vF#6+bU&=~:BC[EjC7hngY.!nAsd!{0/Q_{AJ^`h*5/t_h5=;V+Fj' );
define( 'SECURE_AUTH_KEY',  'l0%1s`t17kF0orc|197%#q~uCg0EO{F!-QFEm8+E9aLD&]JO]?lV7moKcUDFAIR9' );
define( 'LOGGED_IN_KEY',    'N.@,]7`y@d:9nTD|9jFx(lZ2VzOq#8o+qa./LemcdJ*Qyn%CZ>#%}GZvfDKMOv13' );
define( 'NONCE_KEY',        '<>yQm._d}JC!e4PKdj|^NNbjApol~%J&pt88F&DD<L?+R><6BKo{]5X_~325Eu4$' );
define( 'AUTH_SALT',        '=fLx]&IvUiio%QM6+m_3M62bzZ]f*uk#FD9)YB{ZZbP8rQM^J#8H#$Lf%#,+_Ca#' );
define( 'SECURE_AUTH_SALT', '[CO:mouh+KNQ4Bic~rCy|DNV,-z^(iCWne#RU`?!@9yWszYqF|Gv/sTolmTP/cGP' );
define( 'LOGGED_IN_SALT',   'kTgyEwXva&&@[w9myr_^bKFYh:nNw_:W8X)^qoHqzk(CLW*mb{HLi+/+|Genqccs' );
define( 'NONCE_SALT',       ')9x%^x/#hUG=ck#SDhJlyJo,8R*v6 [&.y5waU%C7>2W)@DE_4fU8:cJ&xs;@t%3' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
