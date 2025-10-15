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
define( 'DB_NAME', 'author' );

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

define('JWT_AUTH_SECRET_KEY', 'my-authorapi-secret-key');
define('JWT_AUTH_CORS_ENABLE', true);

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
define( 'AUTH_KEY',         '<k3?s+f:W$o)Qz=.l@,;;rlp2rf8k9fS;`p{^.ye+^5AVn`-fj>V1EvXQ3CpDnar' );
define( 'SECURE_AUTH_KEY',  'c{t+a[ckz/u3]/h9)}C9~*8Q#Ss)Yu[?EI9Ry J*6d#pLNF&I<>=KYz-BLUjtM7W' );
define( 'LOGGED_IN_KEY',    ';UH>^z Ks!fNR ac#{O_TSTQC[#-DSFPoF0O)CPaEiUTsYhKQSHLz#eRb/lD6M,S' );
define( 'NONCE_KEY',        'l$i #!}+<Mx)]a*~8ND!!M3zhd0l-{~L:q*K35%ZIj!ZpvO>-?|+ji#!#WPYMU2.' );
define( 'AUTH_SALT',        '@&s7/tofJa(N4Y*)?nBJ?TIm7Ud%%[XEL!eUGQsH0)h$`tpR:YQ*$rw{Y,fQn/KA' );
define( 'SECURE_AUTH_SALT', 'aaBV5Mh;dit;x=7nBOe&7Y|ahQD~fuf@6,y;=%>c^#8AF<e_J`z[X1y<Q;>znrj(' );
define( 'LOGGED_IN_SALT',   '@`o10R8rC5S;O;ZNIg |yYZ:KOQ5HHSK%1gCoal;g?m}F[)OCR9cE.#Emx;cQ</E' );
define( 'NONCE_SALT',       'Jw{j+s^R~wt6#/HLzi}nDVq*nf.akX-W_lE0}zwkA/WR!IJ~[CZYl7-x$RncX$YN' );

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
