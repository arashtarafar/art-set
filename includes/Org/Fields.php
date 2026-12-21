<?php
/**
 * The organisation fields a site can fill in once and show anywhere.
 *
 * @package ArtSet
 */

namespace ArtSet\Org;

defined( 'ABSPATH' ) || exit;

final class Fields {

	public const OPTION = 'art_set_org';

	/**
	 * Field key => label and type. Filterable per client with `art_set_org_fields`.
	 *
	 * @return array<string,array{label:string,type:string,help?:string}>
	 */
	public static function all(): array {
		$fields = array(
			'legal_name' => array(
				'label' => __( 'Juridiskt namn', 'art-set' ),
				'type'  => 'text',
			),
			'short_name' => array(
				'label' => __( 'Kort namn', 'art-set' ),
				'type'  => 'text',
			),
			'org_number' => array(
				'label' => __( 'Organisationsnummer', 'art-set' ),
				'type'  => 'text',
				'help'  => __( 'Visas på sidor och i formulär så snart det är ifyllt.', 'art-set' ),
			),
			'address'    => array(
				'label' => __( 'Adress', 'art-set' ),
				'type'  => 'text',
			),
			'city'       => array(
				'label' => __( 'Ort', 'art-set' ),
				'type'  => 'text',
			),
			'email'      => array(
				'label' => __( 'E-post', 'art-set' ),
				'type'  => 'email',
			),
			'phone'      => array(
				'label' => __( 'Telefon', 'art-set' ),
				'type'  => 'text',
			),
			'bankgiro'   => array(
				'label' => __( 'Bankgiro', 'art-set' ),
				'type'  => 'text',
			),
			'swish'      => array(
				'label' => __( 'Swish', 'art-set' ),
				'type'  => 'text',
			),
		);

		/**
		 * Filter the organisation fields.
		 *
		 * @param array $fields Field key => [ label, type, help? ].
		 */
		return apply_filters( 'art_set_org_fields', $fields );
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
