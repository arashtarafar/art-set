<?php
/**
 * Organisation details: settings screen, block bindings source and editor data.
 *
 * Staff fill in Settings > Organisation once. Any paragraph, heading or button
 * bound to `studio-kit/org` shows the saved value, and falls back to the text
 * written in the block while a field is empty.
 *
 * @package StudioKit
 */

namespace StudioKit\Org;

defined( 'ABSPATH' ) || exit;

final class Module {

	public const SOURCE = 'studio-kit/org';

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
				'label'              => __( 'Organisation', 'studio-kit' ),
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
		$file = STUDIO_KIT_DIR . 'assets/editor/org-bindings.js';
		wp_enqueue_script(
			'studio-kit-org-bindings',
			STUDIO_KIT_URL . 'assets/editor/org-bindings.js',
			array( 'wp-blocks', 'wp-i18n' ),
			(string) filemtime( $file ),
			true
		);

		$fields = array();
		foreach ( Fields::all() as $key => $field ) {
			$fields[ $key ] = $field['label'];
		}
		wp_add_inline_script(
			'studio-kit-org-bindings',
			'window.studioKitOrg = ' . wp_json_encode(
				array(
					'source'      => self::SOURCE,
					'label'       => __( 'Organisation', 'studio-kit' ),
					'fields'      => $fields,
					'values'      => Fields::values(),
					'settingsUrl' => admin_url( 'options-general.php?page=studio-kit-org' ),
				)
			) . ';',
			'before'
		);
	}
}
