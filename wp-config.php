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
define( 'AUTH_KEY',          'pJl%evKVx$bY(@)2d!dzeH`1K6 XQAjIkUK>B^)[?{iU-{*an@j1GM1cvR3cod0`' );
define( 'SECURE_AUTH_KEY',   '<|UBz%_,|iP8V%fc4$_=;:tkzo+/M*(pY/rrje(cE+UJ[8OJE7GV@Ni=(T&^+Rwk' );
define( 'LOGGED_IN_KEY',     'C*{ft8rE/0Zp]iUpxV%&.x[m*x3 @cXs$j#e>ENhJJ38l%ia0!}k7i V(u$?= Nd' );
define( 'NONCE_KEY',         '9DWS%k~[Kjd~Oe/oS+F>S^^gEXoGn!;zyTCBd[M-TB$dPvaCuyBaRz+ qHpk76{!' );
define( 'AUTH_SALT',         'OO_QRB+nZ,_mlJ_!5YU_kSrsd$8U9DI_1g+iT55rRCS&4vu`^kgXvWijC1#^ !n3' );
define( 'SECURE_AUTH_SALT',  '@UOpx1F+]P>WBk~>>~+@xhX6>fFIY1 S];6{n u-H*+CNL2:|y}x*FsKDQC$f}=p' );
define( 'LOGGED_IN_SALT',    'K);TWsv %`p:sY7D:tx,lC^J@yP$iKWTCR!zCsm0/!sWa37P`FreU2NP)w7YcMj2' );
define( 'NONCE_SALT',        '?1`j}o@{jH(.Z%D30s^VQ12!)@|GZj`2$qxv[Um(Yt<kWvTeE}~[}&&M;AIWK1nL' );
define( 'WP_CACHE_KEY_SALT', 'xh<URG]oy4bBajZl@2PlY<$qXAwf48tN8[k*v{ZK<OOeMeLgpD|UF1,,C;sOQ/wm' );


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
