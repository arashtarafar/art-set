<?php
/**
 * Organisation details: settings screen, block bindings source and editor data.
 *
 * Staff fill in Settings > Organisation once. Any paragraph, heading or button
 * bound to `art-set/org` shows the saved value, and falls back to the text
 * written in the block while a field is empty.
 *
 * @package ArtSet
 */

namespace ArtSet\Org;

defined( 'ABSPATH' ) || exit;

final class Module {

	public const SOURCE = 'art-set/org';

	public static function register(): void {
		add_action( 'init', array( self::class, 'register_source' ) );
		add_action( 'admin_init', array( Settings::class, 'register_setting' ) );
		add_action( 'admin_menu', array( Settings::class, 'add_page' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'editor_assets' ) );
	}

	public static function register_source(): void {
		register_block_bindings_source(
			self::SOURCE,
			array(
				'label'              => __( 'Organisation', 'art-set' ),
				'get_value_callback' => array( self::class, 'value' ),
			)
		);
	}

	/**
	 * Server-side value for a binding. Returning null keeps the block's own text.
	 *
	 * @param array $args Binding args, expects `key`.
	 */
	public static function value( array $args ): ?string {
		$key = isset( $args['key'] ) ? sanitize_key( $args['key'] ) : '';
		$val = $key ? Fields::get( $key ) : null;
		return null === $val ? null : esc_html( $val );
	}

	/**
	 * Register the source in the editor too, so bound blocks show real values
	 * and the field picker lists the organisation fields.
	 */
	public static function editor_assets(): void {
		$file = ART_SET_DIR . 'assets/editor/org-bindings.js';
		wp_enqueue_script(
			'art-set-org-bindings',
			ART_SET_URL . 'assets/editor/org-bindings.js',
			array( 'wp-blocks', 'wp-i18n' ),
			(string) filemtime( $file ),
			true
		);

		$fields = array();
		foreach ( Fields::all() as $key => $field ) {
			$fields[ $key ] = $field['label'];
		}
		wp_add_inline_script(
			'art-set-org-bindings',
			'window.artSetOrg = ' . wp_json_encode(
				array(
					'source'      => self::SOURCE,
					'label'       => __( 'Organisation', 'art-set' ),
					'fields'      => $fields,
					'values'      => Fields::values(),
					'settingsUrl' => admin_url( 'options-general.php?page=art-set-org' ),
				)
			) . ';',
			'before'
		);
	}
}
