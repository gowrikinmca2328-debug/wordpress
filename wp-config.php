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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'O*XDri/V+JIDi0iHH9{/6RjVuxF;*V5;,~t%.Xt!qD~mD3x CEn f)X+#fqI`I)c' );
define( 'SECURE_AUTH_KEY',  'X?#|%.scTU.waa207P!M)T>%*buhArM(%]G9<wME~lLkZ.ciK6QPY3k;5l:DLCs<' );
define( 'LOGGED_IN_KEY',    't?mR;ddD+V0B B*LFA7*]YDAw[Q wkG^dy(9K|g>fc,;HhX+z2.B7`O}MooHs;D.' );
define( 'NONCE_KEY',        '`;5uKuxGm.s<zLU&%v*WH9NjFYJ{A9_MTrnnz0!zZmB{(exCho@ksB_6*q{>(T2M' );
define( 'AUTH_SALT',        '#{i@Il20>(A;8>H?lQ~*DQM|XE4q]l|NBadkg,Zk?d)kkh:Ih<F5#-bd|]t8Ka?S' );
define( 'SECURE_AUTH_SALT', '<eh R`qvjYfM@B#(DdW{a,x(qtKR1g},XuLU?wjXxF`C.sK|!CLY 2m,4vH>Ct[F' );
define( 'LOGGED_IN_SALT',   '$Kb+]Ju:_Cgk==_A=4Ryqf8X=p1 a9Z@zp &FR{(*tA vM;x (4K:Vt^]8dExr5:' );
define( 'NONCE_SALT',       'y/Y/:|[zW99S;cQ6o%m<r(Jd0F~H]oZf@ qu;?3!@,Y 4xZP6P/SKG4ywAgfp*kj' );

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
