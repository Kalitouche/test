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
define( 'AUTH_KEY',          '+.c~79aPyG)vH-<y^uH.FWgb!L*@*&k+!=U`a(SWh)B,7gmcgzBSf6%Ag$F6|^lY' );
define( 'SECURE_AUTH_KEY',   'c{8Ymc@APx$lkxGAvqh?d5I5Am9n~N%tg*}~kJ?e6BVd~|t.E]y9;hOBd<Cuv/Ux' );
define( 'LOGGED_IN_KEY',     'Bvb{H3NEtaH;GxQP5RNI:NH~6*Mnl(9_aNHg9dmhg!~$;=1P:ix|(*8XTv7e:R!*' );
define( 'NONCE_KEY',         'xy5Jt;e)<<P|{Lf7~*tsrb0Vx)TwW)CL`|YFCCz5TkXAY3Dp}~& v>rUx;Jn:SY(' );
define( 'AUTH_SALT',         '~emuR#]~$wH)1VR{R)+?e-zZSnc5Nlxnb.=,+Y:;,-pd,P#p!7j`JqY%=gOllh70' );
define( 'SECURE_AUTH_SALT',  'Iup9L+ A;NFNw;Ps.Z:hqGs+_@7;y%1tjH@r_G1/>IQ!jsD=>nVRJNR2ys@z+#P~' );
define( 'LOGGED_IN_SALT',    'SH/Z7K[=1:}Pj`8o[6:9^K+-]*h=U1),:|l.9[S&R;1:dnl&6_c>Y6=65>^H{/)V' );
define( 'NONCE_SALT',        'WbQ4A_$|?9`%HK:gsjp6jIK/9sY5:tb7!U!_aQ@Jdq=)$?2M~*k&(F}_&lxAX9Fa' );
define( 'WP_CACHE_KEY_SALT', '{|;/xfs@nBfFYYg6kHm#Ef$>[h.!-U<=  bD&/K|3VJG?2U@cZJ5zo:QJ3?]*:X$' );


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
