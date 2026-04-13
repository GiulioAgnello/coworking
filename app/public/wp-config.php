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
define( 'AUTH_KEY',          'G._gvECa-o}}*R+dgc>_F*NLF$=ENH#03pQ;0BwPGaue; Xl_&M$!5#T12&DOsyd' );
define( 'SECURE_AUTH_KEY',   '(BTGNx*0T@/!1p,|B{ech~@gny[s[.S}pq~>7U88q}Gx^A~ bS?Y $an)27s*oLw' );
define( 'LOGGED_IN_KEY',     '#=xpu(rPERRDa{94jY]`J^yk7WJA%To]RTSB66gJ=|EPEMsb8rF;|8!GRWM[^}&v' );
define( 'NONCE_KEY',         '{q7I[H[DnL+o)ba&]}MpIJQ>.x{DR4s$?e>MzBj-VYJ<ZA3~3.4]Aa:,v]ttsyi?' );
define( 'AUTH_SALT',         '$`~SBc1ZC>]#z/(Hd ^i3;GH_tkE6as>1[H@ihZ%lA9Sfd:$-r61`SOG?3asr~74' );
define( 'SECURE_AUTH_SALT',  'ygX5LlOBH C[>+0oCFoJk[&6Fa}~1mCN;a;BN~^b~#;rMWN2X;kM82;XHb!6l>o9' );
define( 'LOGGED_IN_SALT',    'J:B+[Y6i_FPJWUCjH[UJdZDklo-MB{{@]<w:yNmeo8EfUl}D&?f8v)zjbBp$ECHo' );
define( 'NONCE_SALT',        'tH$W[`},#n^`&Fu~&}q;`&}$rt@rKa8w_,N_!*C~PlUc(%?om?&BRG6MdH%C]IZe' );
define( 'WP_CACHE_KEY_SALT', 'agS>$8*5[1?cO_43=Bc QX}&$=WX!8Aj:-4r=`V31{t)QKs/md{0:3z/m;Ulc1y#' );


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
