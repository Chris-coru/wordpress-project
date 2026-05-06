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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'module169' );

/** Database hostname */
define( 'DB_HOST', 'db' );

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
define( 'AUTH_KEY',         'NNwpL.z(!{m-!aS2FSeU+Z{J=H/TGvce)C=i/UbAg(%.(qwlCwA98&U>peHJ}&W?' );
define( 'SECURE_AUTH_KEY',  '^mww:39AZ~GjF*Vy[b{O#%eHhy:/ov<?xwSV9M~o?!S ~gHu<jH{+I# tk6q%N#X' );
define( 'LOGGED_IN_KEY',    'MnH)Mo0iB#<B:[&{#s{dX7LIL1U)(K+8eg--q(uYs|yptkrTfFJw{ 1[t;#)w(/5' );
define( 'NONCE_KEY',        'J[:hS{`#J.}f9LF^^|yGj+i%`z:-e5;7rf)3vnsl=i+p~;%{6(u:k3]R{qET>70z' );
define( 'AUTH_SALT',        'aOwu>}D#FK5.%o$434%]A,=2%^rD/R*i2;RA~(gzfFxA?G@LYNrIP^g{4q_43yqP' );
define( 'SECURE_AUTH_SALT', 'B;@dA^!d9kP3+uB/YG2jzhsQYyES_Tx|C4:%n`i@$>[+y=api^T^zuXJ6l$.v:2i' );
define( 'LOGGED_IN_SALT',   'c|j_K,}H[$HgYtn7C28rNMOvX7CqI[Y<f^Cg5o{B0xKs)Oh8^A]lnWr)x?}zI?Yo' );
define( 'NONCE_SALT',       '?;^E`bRvB3qo#oj:7AV6Uon9l2*jLUk4WmY}5=`Qw9>jFK{a0FN@oyuUTWyha%dD' );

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
