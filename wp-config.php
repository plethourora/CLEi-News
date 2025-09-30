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
define( 'DB_NAME', 'website' );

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
define( 'AUTH_KEY',         'M*2->m0[YXMhGki~|+QG5u6!,ujZOL,irL5I9I@~i,~k`YCl2#k#l=LM4_`Z*|CR' );
define( 'SECURE_AUTH_KEY',  '~@Squ)VM/nle/U:TlHVM/YX9(mF.(Me<72e`?bWRqVDdSEB?@`4KGk4x18g?5&5b' );
define( 'LOGGED_IN_KEY',    'S/x7sdT$!CHI DW*9F$92&9~9HMpy$KtdPW7)<{]3[P6Fifk$2A*Cq}@!Esk.teu' );
define( 'NONCE_KEY',        'YH0p;IZu.@fEV8<%oh{-L$<:iiWD:&TD3R>+UVd<hS1~s`Y7^z@+yKZ]c<|ql!MU' );
define( 'AUTH_SALT',        'P.%1zpXc=nI/Ay1mG?#3$JM(B;kMQKtR~C,be&5f8K_[%(LOAYV8LgcAi7yR]KEE' );
define( 'SECURE_AUTH_SALT', '$l -12Ru&ec?&M<#8,z%+S_,47s``_rt*_?!3q?DK&n9:l)^x9}44b}i$t9$r|yW' );
define( 'LOGGED_IN_SALT',   '5rFvX$CPdDQkcr`+NX|}yA.bpfCBp9th?D7it;T>lw)eSy_bMbEu@D;@&L4)rWZD' );
define( 'NONCE_SALT',       '8}g-g ,=Ya6G%vc vCe)prm@{`/J3GY9q/&eR+HjhT<l}R2pp{.ayhC*<&I83_wa' );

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
