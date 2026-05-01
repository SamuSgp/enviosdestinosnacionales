<?php
define( 'WP_CACHE', true );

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

 * * ABSPATH

 *

 * @link https://wordpress.org/support/article/editing-wp-config-php/

 *

 * @package WordPress

 */


// ** Database settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define( 'DB_NAME', 'u714961289_wp' );


/** Database username */

define( 'DB_USER', 'u714961289_wp' );


/** Database password */

define( 'DB_PASSWORD', '/9g6S7i9aXo' );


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

define( 'AUTH_KEY',         '9B[|oZj2nC:Lxb+D@2^whqog*@l&jFQ/AtAXX#V%(=,e~DaSO dlsg[RgXbimv_r' );

define( 'SECURE_AUTH_KEY',  'n273X6n_8(<sEe;92tuDSU3}s&%;$fXG&k1X}yX[&Ix,?Bpx?o5=betW:J3a^7K.' );

define( 'LOGGED_IN_KEY',    'w7KX,94i3sMj@2P;AL6wiq}SSk*<+/D. Oz&Z0~HY:)bf_w~]d+6sn~0-Nr@m7f4' );

define( 'NONCE_KEY',        'e2Xc-QY)1g1KRyL`g6*Py*G[wfy/U0yhI`7iJCVrw-|l*i]~]^2:POn(-&^91T80' );

define( 'AUTH_SALT',        '>]>Is5% ;T++`8~Lh#)?`1CQ;SqzTyaqD`.(G;j|=D=sg#>>cH}6uQqDet>8TE}l' );

define( 'SECURE_AUTH_SALT', 'w+.29}*U5+wF0_cd2`#V5HX.]bw@dpZ.nVQoD[x`7UZEY4H2H*-V&Tq~-ht:+6R0' );

define( 'LOGGED_IN_SALT',   '<nH=:(K(R4brjEp!lz4IJ *YCx0K!vhAV0e==@9^s~Ed{98zTYO-g-z68xAm{f_`' );

define( 'NONCE_SALT',       '/yI;^SgWn[r~M39c1(:m]8PB:#JYbb1(7Xa=R6oH<w/Jm/zpW{dUD=bgFk0GXphk' );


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

 * @link https://wordpress.org/support/article/debugging-in-wordpress/

 */

define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */




define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */


/** Absolute path to the WordPress directory. */

if ( ! defined( 'ABSPATH' ) ) {

	define( 'ABSPATH', __DIR__ . '/' );

}


/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';

