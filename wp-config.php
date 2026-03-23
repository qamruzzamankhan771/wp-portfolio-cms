<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'xvV7KYTt_5}V /j@N)59y42,W]gj}y1_3ZHfL:d}cE8@^sS9KYG#A 8#Sn@33$8d' );
define( 'SECURE_AUTH_KEY',   '+XT-iV:`R.d9B;g3a5$C<:J8iL0b*bzADqKVfwzQ9H]7<D:3a0&o]ffHd[}s*H4*' );
define( 'LOGGED_IN_KEY',     'Sqa)+TXznGqMR#<piW)Vs<<U6W^p0)maMP%zU1Sbh3Xa??HY,^$;(*g>^l}FG]`t' );
define( 'NONCE_KEY',         ',>9(8{xbe}<.f@4FRuvZ6jVfp9B*k`Zj0XKaY~8:?m*etVFTNnVYv@0RB)u){yNR' );
define( 'AUTH_SALT',         '%HD!!EyxIC&2I8=!=_k7NKCjx;{ ycRun<9ox+RuHIn z t;eLx!~~u(OzbFw:#]' );
define( 'SECURE_AUTH_SALT',  'Ga=+.GK{{ksy$5Y&]U&cWM,ur+@GuYtkb#UIU7D0qYG&M*Ts<_1mB(=!GvM%}Yd7' );
define( 'LOGGED_IN_SALT',    'c)+}/bqHL)bEt;[.ZnG0A,CXii@h7_#4Z*8.nM5dc9q *G+l+dp(Lh*NC4_QlD2a' );
define( 'NONCE_SALT',        '?*a$%{v&e4Iaa#_&z).3@=+)D`.=~4OGbtvbEs[b($WUf4*4R&]#%I]~47CnX6Z@' );
define( 'WP_CACHE_KEY_SALT', 'R*?<OA9;t<A=QH]4hu+d/SD|$dL$Sft>tz9u}jstep~f_ssL7-wrqU1y.Vo[b7z/' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
