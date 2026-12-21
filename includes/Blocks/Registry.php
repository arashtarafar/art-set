<?php
/**
 * Registers the plugin's custom blocks from the build manifest.
 *
 * Blocks live in src/blocks/<name>/ with a block.json. `npm run build`
 * compiles them to build/<name>/ and writes build/blocks-manifest.php,
 * which WordPress reads in one go (no per-block file scans).
 *
 * @package StudioKit
 */

namespace StudioKit\Blocks;

defined( 'ABSPATH' ) || exit;

final class Registry {

	public static function register(): void {
		add_action( 'init', array( self::class, 'register_blocks' ) );
		add_filter( 'block_categories_all', array( self::class, 'category' ) );
	}

	public static function register_blocks(): void {
		$manifest = STUDIO_KIT_DIR . 'build/blocks-manifest.php';
		if ( ! is_readable( $manifest ) ) {
			return; // Nothing built yet.
		}
		wp_register_block_types_from_metadata_collection( STUDIO_KIT_DIR . 'build', $manifest );
	}

	/**
	 * Inserter category for our blocks: set "category": "studio-kit" in block.json.
	 *
	 * @param array $categories Existing categories.
	 */
	public static function category( array $categories ): array {
		$label = apply_filters( 'studio_kit_block_category_label', __( 'Webbplats', 'studio-kit' ) );
		array_unshift(
			$categories,
			array(
				'slug'  => 'studio-kit',
				'title' => $label,
			)
		);
		return $categories;
	}
}
