<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'newordpress' );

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
define( 'AUTH_KEY',         '776#JF^XBeSXr_4,F9 4dOq&PfN_f(+<>s!8azwV{E!H_w(u fa2&SGrrpQ}!nZ/' );
define( 'SECURE_AUTH_KEY',  '0,Zc/tr`ip%z{_rtzCuP15f-p$T#=9sr2j2V/u-7svagqCGgz8GLJ4Z=^9onL;]W' );
define( 'LOGGED_IN_KEY',    '*hy=}y:>?`L:m4@j*/es4oxFZzEIHRZXRF{1y)@M)Z$Yq!C:1JZuyqsg>$f/7c%U' );
define( 'NONCE_KEY',        '2|D*<bj.>HUuIejloBF~j=A~YWA5->u^B/gJD}4_W2@0UFl-}59S(z[mbSaj4|y%' );
define( 'AUTH_SALT',        ':R-%n-N%{X?koa}zqx:y/DA}L=Td6= p(Y /p0?1/y0P[df:Ya7ZV+db[BC$UULA' );
define( 'SECURE_AUTH_SALT', 'z:9+K%wUb/H1?jF{N%g]3w@RAmJfq9!4v7,-0sojmrSI<MSuvi -`OC`TK=ljS^}' );
define( 'LOGGED_IN_SALT',   '7G%:j+Bz_tGW4S!+L:|f;/,rRRDK91_IK} [9$ibk,Y`B8*: wk03 *-GW=.&V~%' );
define( 'NONCE_SALT',       '>=TY^n6ArL$od%x2/Dl,ucJ5|1x-qWOw?`w9t`DdwZO#:0q} ]#9K[dMDmV6I7N;' );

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
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
