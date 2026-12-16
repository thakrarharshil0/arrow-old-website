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
define( 'DB_NAME', 'u778950420_7Zw6A' );

/** Database username */
define( 'DB_USER', 'u778950420_6QAB6' );

/** Database password */
define( 'DB_PASSWORD', 'BoMsnwReNE' );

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
define( 'AUTH_KEY',          'V/?Sll:v_DlqzsUES~<b]}9wd:!.yaNS.S>xoykmQ>pBqY;_xL>PD((i1e&+Cx(2' );
define( 'SECURE_AUTH_KEY',   '6KNszsf}Q&u7{ugdl({Yj@Z#$Z6i?84qpdM/tiwZl!:-~c`G-&Fe14[}ojtW!?K4' );
define( 'LOGGED_IN_KEY',     '97|BJA$Re0n}G#f#%V/C.+p$SEj&[H]X!L`04t6+xKv#2KAmL/$5uS _>Bg4Q6Zd' );
define( 'NONCE_KEY',         '0;WQxOrk#0j48}FhP^GP;)iRihB@wn~:4o0>rdZ YKg0pkmO}Eo@O-loF:Flt*lS' );
define( 'AUTH_SALT',         '5xG6{IvO{i1]{;{[8EX8I ]4VJOQW.jNs=2@gm31LYw[Eu{@dXa5&[l&Ay(|3.Ar' );
define( 'SECURE_AUTH_SALT',  ']@]Lpryjz$~Op>3W!A_QQ&`il4;bP2l?-J-?JgM!0<#~V]:3d%BW[q=kJ.~;@nY(' );
define( 'LOGGED_IN_SALT',    '8vX,p~72@]&G7n}s+L^[-}PSf`rFV@FACWi]y=U{Q(7?MSr6Db)@.k*r(HF&Rg>;' );
define( 'NONCE_SALT',        ' }=D=h)PUs+X 3K2k]ry1jt!Qp?1+]w`c<[&)I$Mv(@6v5rQYzW; `r__Q?EK32 ' );
define( 'WP_CACHE_KEY_SALT', ';^7jSl*=Ln5&:G^r FMw5@scP,Ls{Bnk%Q>dRn,RY`EYbBQJjW{~hh,hXq|gipA%' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '48f9ae4987f203832d1a4436ffefffaa' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
