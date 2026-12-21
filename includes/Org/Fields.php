<?php
/**
 * The organisation fields a site can fill in once and show anywhere.
 *
 * @package StudioKit
 */

namespace StudioKit\Org;

defined( 'ABSPATH' ) || exit;

final class Fields {

	public const OPTION = 'studio_kit_org';

	/**
	 * Field key => label and type. Filterable per client with `studio_kit_org_fields`.
	 *
	 * @return array<string,array{label:string,type:string,help?:string}>
	 */
	public static function all(): array {
		$fields = array(
			'legal_name' => array(
				'label' => __( 'Juridiskt namn', 'studio-kit' ),
				'type'  => 'text',
			),
			'short_name' => array(
				'label' => __( 'Kort namn', 'studio-kit' ),
				'type'  => 'text',
			),
			'org_number' => array(
				'label' => __( 'Organisationsnummer', 'studio-kit' ),
				'type'  => 'text',
				'help'  => __( 'Visas på sidor och i formulär så snart det är ifyllt.', 'studio-kit' ),
			),
			'address'    => array(
				'label' => __( 'Adress', 'studio-kit' ),
				'type'  => 'text',
			),
			'city'       => array(
				'label' => __( 'Ort', 'studio-kit' ),
				'type'  => 'text',
			),
			'email'      => array(
				'label' => __( 'E-post', 'studio-kit' ),
				'type'  => 'email',
			),
			'phone'      => array(
				'label' => __( 'Telefon', 'studio-kit' ),
				'type'  => 'text',
			),
			'bankgiro'   => array(
				'label' => __( 'Bankgiro', 'studio-kit' ),
				'type'  => 'text',
			),
			'swish'      => array(
				'label' => __( 'Swish', 'studio-kit' ),
				'type'  => 'text',
			),
		);

		/**
		 * Filter the organisation fields.
		 *
		 * @param array $fields Field key => [ label, type, help? ].
		 */
		return apply_filters( 'studio_kit_org_fields', $fields );
	}

	/**
	 * Saved values, keyed by field. Empty fields are left out.
	 *
	 * @return array<string,string>
	 */
	public static function values(): array {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		return array_filter(
			array_intersect_key( $saved, self::all() ),
			static fn( $v ) => is_string( $v ) && '' !== $v
		);
	}

	public static function get( string $key ): ?string {
		return self::values()[ $key ] ?? null;
	}
}
