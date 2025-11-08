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
define( 'DB_NAME', 'myfirstdb' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'ieW4YUv;T;X=QVx+T`0+RnZok@+?;n,]4_YD,00cihurtB%[w>5jwI>Wf,L|*b]$' );
define( 'SECURE_AUTH_KEY',  '^I<X3bBS&/?W0y38KxAy4KxH(_RNnogQye3?gw-h?C3kr)spg+}cL}W8q{+qmhy%' );
define( 'LOGGED_IN_KEY',    '5({`p0vuH!gMjk!B,L :AjhR=c`$DLI|}qW+3H6Ukj*A#<hs@gChQ Bb@y+CSTMm' );
define( 'NONCE_KEY',        '~fO:c{qH I5U[GN(b0F5/~^/JuW@0prlc@wpN@_9.?Hgt`.?!)yOXB-j{fcIno0x' );
define( 'AUTH_SALT',        'b7jy_32b 6@u2vTYeEbg`37/c`r0G#vqH5v7a&Yodq ![^|aJPG!)ssu =@3 [WL' );
define( 'SECURE_AUTH_SALT', '17C`qP*4mK`jg[eNK]zAH_q?`VSSg4d]+CB>E#T(UY9Ob9|]I%qnJ)L}`Am+nvx|' );
define( 'LOGGED_IN_SALT',   'o`[>J VL[m%J)~TUpDV_b;%6L-/{Bbnj<pu./jSlo:N=>Yu{l_LH+D+B6FG;W*M5' );
define( 'NONCE_SALT',       'h!y;So&l<?me+Rgy=x>rRiw;#EN#w.[ojjg4m(Ngm[19]o)h*jN?7JPA[oWq| 2M' );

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
