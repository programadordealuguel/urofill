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
define( 'DB_NAME', 'urofill' );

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
define( 'AUTH_KEY',         'F.mJMzg-1wN p0v_wFemtHb6JC?jS;riu=6+US1q&[)}tMV|s30 ^G#LkD4)VD4u' );
define( 'SECURE_AUTH_KEY',  'mY!{4Uvr|6<efV{-!Zo/GnNDlh,1pK2c&!0+;o/tD7S,Li*=JD_8^kTx4(TR jNr' );
define( 'LOGGED_IN_KEY',    'e>CVlbB^NqY?j+R#O9phnSx`R%uWj:dJjdgL2v$C[;w7*Gnt;$._yd0R~<F35)q8' );
define( 'NONCE_KEY',        'Y=Kf-kkSt%+ h{.cx-O4C6fiH&oWR-bElw]<XSYMo<y?dXao;r[WRt^15D>(EKhW' );
define( 'AUTH_SALT',        'e5(k046H)Ut&;|Cw;kDo1~~7`FxXElqx[T:7Ga6&ZP)KJcXH2kcwd>)e`B:O>;c_' );
define( 'SECURE_AUTH_SALT', '9`gF6r6h=E 3#F?]{Y3^|^&8Qd5a0zTA|?/0aP%Xb 0my+CuKkl2:`(DTK7x/!ce' );
define( 'LOGGED_IN_SALT',   '208R6o@ksAaS2z>)#y6 /2X]S9@w5d]riahi4r><@v9RBIqAg*1 wt<{,m)KG*d|' );
define( 'NONCE_SALT',       '>KIk@ku(e 2?.xF!acK dL~pw0%c:+feA<]/723T/1ja|fE),d`Zzx2p^S/7=o{+' );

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
$table_prefix = 'fill_';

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
