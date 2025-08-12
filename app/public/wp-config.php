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
define( 'AUTH_KEY',          'G>KWG4CAlJVX-n8;!PCmvzcq|D1 Ka*xMp8Dz0)Ik]6ypUz<N5d&^EFIDO1d{Tdu' );
define( 'SECURE_AUTH_KEY',   'K?rdCX,.4iOZFwRQR<1)y0D]84%{wZd5*>Wy:-f!;`l/UI$D@_3*`smi#WO n.}d' );
define( 'LOGGED_IN_KEY',     'HfPpu56%o{Pt GSF6$ ]+mbVHo$o*M8ZbSQ;{_8h1>N!2*4)=ut2C#-uMJvuwz| ' );
define( 'NONCE_KEY',         'Y`{4+5IR &}?<9fW$bCAQDB-X`ya!/ w;Bp2VwH@n;+sYA6]fO/:!#[~|3<-`L1B' );
define( 'AUTH_SALT',         '-V6Af])WJbe~0{Qd8/>FL?V&#X`G{qQVirQYo|5^Y$$q1ET7`%!K:brn}X+0&Wi0' );
define( 'SECURE_AUTH_SALT',  'D,/<~[s`8K^aHko}oHj6w]B]]D8i||:V)N,!jJj1n-N1@%?&|L$/$@]VivVKCl 0' );
define( 'LOGGED_IN_SALT',    'h_-@9:-J*paCw-{`,Sqz<[;#Z)gF3$q=xD0@>St6,,X(k]<f;r)x@n<2Gr0O+VSX' );
define( 'NONCE_SALT',        'sMy{fC(8<&5+y_vO=f)XUV@lC(0%H|5&rJ#uV?R1z+H*(fr|/[<sj)d&qB$G#~C&' );
define( 'WP_CACHE_KEY_SALT', '{Jq&AGY$E2,[ODa!A3s%wtQj~.J9Js?t3#?[4eSohWJEvI(glBgIS}NMime&Rl;R' );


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
