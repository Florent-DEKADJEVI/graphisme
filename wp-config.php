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
define( 'DB_NAME', 'graphisme' );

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
define( 'AUTH_KEY',         '*s*]$Hn*3:)iPrU{0CX+uwQ3!cf)~9A*.wO|?e@qZiXbYZ1,NwDk(>uTY9$-co0w' );
define( 'SECURE_AUTH_KEY',  'd-PQ9M~E2J6rIC@Wh/XB,,ZWGdRU<)&[8Ch;_c]32&v-otpF?a`L2fq+G9J${!vN' );
define( 'LOGGED_IN_KEY',    '6U|ESCkN^agSOYJJrN#3OnjP*r1E/~Eu~A~C>II=ka7PStH>|C-(-N82&$q[4[N>' );
define( 'NONCE_KEY',        'THV/Gm3P4[_TL*3eKUzvV2ro.mKwg*&AK^UWcG(3`S8)Q&OETuWFd}hG>Yj.N!Mg' );
define( 'AUTH_SALT',        ';.ir1 (`^T)t;K#JdkS}d5-l0wokMJ&ijv{d_1{d_kz`5G1|1H*TwITfwx;B9~ }' );
define( 'SECURE_AUTH_SALT', 'sryXgJOo/GD82L]gcrK*t<X~+}/ @F6MrnqG`@{L2X}tufvq[,D78=Jn^1)rjoEU' );
define( 'LOGGED_IN_SALT',   'Xi7?f7wZ1.qVh61w1mQuvp.s*%<1T^(|O+jBO{UNJQ RA`5syH+w !P.~`8V0:Ea' );
define( 'NONCE_SALT',       '.yu89)7YeZU.Gv~MyD8;qZ^|t`eV?%f@F5l2bN>J?4!YY1)~R:7VI1UmXl72+w:~' );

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
