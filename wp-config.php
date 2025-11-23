<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u577868056_R1oNC' );

/** Database username */
define( 'DB_USER', 'u577868056_HdxrB' );

/** Database password */
define( 'DB_PASSWORD', 'Paginaweb12345' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          '8T0GD(Dz@Pq|88#<E^>|+]>W~,^NzNY%E$p0<t@cl&%$?^nb3lQrsVUX)8}zK(ZD' );
define( 'SECURE_AUTH_KEY',   'MYk.YW%-r5Puw%(<7bRU*4hr3W|xgcTh?9u@JCXJhAkBjz.s5UJ}n.57|/Ppb8le' );
define( 'LOGGED_IN_KEY',     '7@b[3aN 2QG)o5F@*{&s^^[hXB,W[;};/f|H4?3GCK9JS^>a|UZa]TBfM>AUrGzt' );
define( 'NONCE_KEY',         '{&l|[%Y%ol!#+y&N,@USiTUDL:Dx3rEs. 2^%CX`!-,SC:Y?rd$vWi;Q9y<53{>z' );
define( 'AUTH_SALT',         'cn5,Z35YrBJ5,A53%=5p5PHI%zNbItE^wEtCZx| 7[RS5;2`%yM#nq5|(fPt{Xw#' );
define( 'SECURE_AUTH_SALT',  '^<9FL7;4Gg-?V4Ko*F7hhQJM&TPLGv4n}h:>#ah?:p<VS)7{iQ:Bn05yMCR] VZ}' );
define( 'LOGGED_IN_SALT',    'Gk+T/M391/}h0c!-_+gTqg1x^r|V)cSN6s#i1zB=[`wP$GGQR:j^AGY*B/&Qhm? ' );
define( 'NONCE_SALT',        '{7Vo,#u&!MVX0$ztm2a*DV.KJlj:I6:u6 kZ|$Po.U5FYN.obj#B@U!Zo6#r0Qvy' );
define( 'WP_CACHE_KEY_SALT', '.[$@rXHzY8{ Cn,R)jpy~Vw0d5_>^t=Ir0jW1r7Ao/!*x]iuWZRF%r2KcF+Z|+Cq' );

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';




define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

define('DISALLOW_FILE_EDIT', true);
define('DISALLOW_FILE_MODS', false);