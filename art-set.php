<?php
/**
 * Plugin Name:       The Art: Set
 * Description:       Reusable site toolkit: organisation details as block bindings, custom block loading and versioned database tables. Client-specific design lives in the theme.
 * Version:           0.1.0
 * Requires at least: 7.0
 * Requires PHP:      8.1
 * Author:            Arash Tarafar
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       art-set
 *
 * @package ArtSet
 */

namespace ArtSet;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';
const FILE    = __FILE__;
define( 'ART_SET_DIR', plugin_dir_path( __FILE__ ) );
define( 'ART_SET_URL', plugin_dir_url( __FILE__ ) );

/*
 * Minimal PSR-4 autoloader: ArtSet\Foo\Bar => includes/Foo/Bar.php.
 * No Composer at runtime, so the plugin deploys as plain files over SFTP.
 */
spl_autoload_register(
	static function ( string $class ): void {
		if ( ! str_starts_with( $class, __NAMESPACE__ . '\\' ) ) {
			return;
		}
		$relative = str_replace( '\\', '/', substr( $class, strlen( __NAMESPACE__ ) + 1 ) );
		$path     = ART_SET_DIR . 'includes/' . $relative . '.php';
		if ( is_readable( $path ) ) {
			require $path;
		}
	}
);

register_activation_hook( __FILE__, array( Database\Migrator::class, 'migrate' ) );

add_action( 'plugins_loaded', array( Plugin::class, 'boot' ) );
