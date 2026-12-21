<?php
/**
 * Boots the plugin's modules.
 *
 * @package ArtSet
 */

namespace ArtSet;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	/**
	 * Module classes, each with a static register() method.
	 * A client site can switch modules off with the `art_set_modules` filter.
	 */
	private const MODULES = array(
		'org'      => Org\Module::class,
		'blocks'   => Blocks\Registry::class,
		'database' => Database\Migrator::class,
	);

	public static function boot(): void {
		/**
		 * Filter the active modules.
		 *
		 * @param array<string,class-string> $modules Module key => class.
		 */
		$modules = apply_filters( 'art_set_modules', self::MODULES );

		foreach ( $modules as $class ) {
			if ( is_callable( array( $class, 'register' ) ) ) {
				$class::register();
			}
		}
	}
}
