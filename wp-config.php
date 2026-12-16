<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u778950420_UmCIL' );

/** Database username */
define( 'DB_USER', 'u778950420_jZ9BT' );

/** Database password */
define( 'DB_PASSWORD', 'LSJIWYr9ub' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'gBiWET3paV{jZa{l:,OfY^@Jy`w0R!V=?)n2FP OC]xGIf*>4^qok9]|)yX =Ilb' );
define( 'SECURE_AUTH_KEY',   '!}ue:K2{](yAwr+yck/w]&H}AK[h&&;+im@<<xDu_gdz5VRj&x];trQriihE:d)C' );
define( 'LOGGED_IN_KEY',     'up5;Qq; ]s>rS;i8#|Swy?lmW/Q#,|#vx};Zn!TGa%t[%g{IbOsOOS(&EXVO=6+k' );
define( 'NONCE_KEY',         '#FAIip~Qtsqi`E]9gR#2[smz^]h`mI][pH8?&+71bF*K1+afJcXr09MWr~/(+|mV' );
define( 'AUTH_SALT',         'o_~DI) O2jQ]VFImJZq`I-<xITy$2A&0h4~NiVXYmd7=Zog:D~k6&|:XO,nr%*,T' );
define( 'SECURE_AUTH_SALT',  'hq5|L8Y`gg yoie3eS _b@sTw>zKe4::wy-96xybx@Oa{F%+zc:sUw*gje8rCB3t' );
define( 'LOGGED_IN_SALT',    'Y/>DgOHo|`]^0{[[gf|iE,mlvc%1&lY>..O`%~nx?C!_Cp2956c`9D$4kqs:6TLt' );
define( 'NONCE_SALT',        'K.:M2!<)z|#nGRK${I:^iAk]!cWg@uV,birKfeT}JLBB4kok,*B)Bo+By_rnHOsF' );
define( 'WP_CACHE_KEY_SALT', '%PCwrw.a;GD2 -cuFY)MiLi%T~[?]f!Y;C!&+1.}+Zq{bA!Zb9u~oHJWk!fKiC2*' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
