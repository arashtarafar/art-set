<?php
/**
 * Settings > Organisation screen.
 *
 * @package StudioKit
 */

namespace StudioKit\Org;

defined( 'ABSPATH' ) || exit;

final class Settings {

	private const PAGE = 'studio-kit-org';

	public static function register_setting(): void {
		register_setting(
			self::PAGE,
			Fields::OPTION,
			array(
				'type'              => 'object',
				'sanitize_callback' => array( self::class, 'sanitize' ),
				'default'           => array(),
			)
		);

		add_settings_section( 'org', '', '__return_false', self::PAGE );

		foreach ( Fields::all() as $key => $field ) {
			add_settings_field(
				$key,
				esc_html( $field['label'] ),
				array( self::class, 'render_field' ),
				self::PAGE,
				'org',
				array(
					'key'       => $key,
					'field'     => $field,
					'label_for' => 'studio-kit-org-' . $key,
				)
			);
		}
	}

	public static function add_page(): void {
		add_options_page(
			__( 'Organisation', 'studio-kit' ),
			__( 'Organisation', 'studio-kit' ),
			'manage_options',
			self::PAGE,
			array( self::class, 'render_page' )
		);
	}

	/**
	 * Keep only known fields, sanitized by type.
	 *
	 * @param mixed $input Raw form input.
	 * @return array<string,string>
	 */
	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( Fields::all() as $key => $field ) {
			$raw           = isset( $input[ $key ] ) ? wp_unslash( (string) $input[ $key ] ) : '';
			$clean[ $key ] = 'email' === $field['type'] ? sanitize_email( $raw ) : sanitize_text_field( $raw );
		}
		return $clean;
	}

	public static function render_field( array $args ): void {
		$key   = $args['key'];
		$field = $args['field'];
		$value = get_option( Fields::OPTION, array() )[ $key ] ?? '';
		printf(
			'<input type="%1$s" id="studio-kit-org-%2$s" name="%3$s[%2$s]" value="%4$s" class="regular-text" />',
			esc_attr( 'email' === $field['type'] ? 'email' : 'text' ),
			esc_attr( $key ),
			esc_attr( Fields::OPTION ),
			esc_attr( $value )
		);
		if ( ! empty( $field['help'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $field['help'] ) );
		}
	}

	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Organisation', 'studio-kit' ); ?></h1>
			<p><?php esc_html_e( 'Uppgifterna visas överallt där ett block är kopplat till Organisation. Tomma fält visar blockets egen text.', 'studio-kit' ); ?></p>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
