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
define( 'DB_NAME', 'blog' );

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
define( 'AUTH_KEY',         'l{[;aOr/F~R,VNP7mXNH} 7;UEX(|Va39%#enU_P2~_E_w;t0-OqYRnzmc3,GPtv' );
define( 'SECURE_AUTH_KEY',  '8-@Tlz7pe@vvvN9BeKN~|b%z}ta{mG~9cJBJ,VugWavJ&l[%^?Bw90,%5}O7S!:(' );
define( 'LOGGED_IN_KEY',    'g_1T`Y  kk3<:8&)T46qN) Bentb#3jVTwdM+QaO=iVeiQTFh1>LA;TSgy}vz&wp' );
define( 'NONCE_KEY',        '>o&h(eu6>c/)kHo:*K1` ~xHW #4x#{26mlZr+e{`W$v1ULh}r]HD2&*MK]8}K@U' );
define( 'AUTH_SALT',        'AdQS0w:zsJD[f8kP[S{Nhx=/LDZzb%x`)OLpMIdPUap2VDOW+H*$cIFTV$|-&=GB' );
define( 'SECURE_AUTH_SALT', '$.J@`he*m+7NKPXlTw](XW|Y.9|CjNT)*XT|pFC7ICOc%UEB5w*U&},[yMvEp3x=' );
define( 'LOGGED_IN_SALT',   'ZCMmm9:|u KNxyXFfu{n|B;<d#Nm6#lM:,$Fzv1%q?+j&yD_ at:_3gxKWt5XET/' );
define( 'NONCE_SALT',       '{HBmbDV<PW(n9Q?2:5$z~Ud[$Xjg%_Imo 6>%@xTal9):~qa x&0B4#U02}:Q:B:' );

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
$table_prefix = 'my_';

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
