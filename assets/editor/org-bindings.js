/**
 * Editor side of the `studio-kit/org` block bindings source.
 * Plain script (no build step): uses the wp.* globals.
 */
( function ( wp, data ) {
	if ( ! wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource || ! data ) {
		return;
	}

	wp.blocks.registerBlockBindingsSource( {
		name: data.source,
		label: data.label,

		// Saved value. While a field is empty, show the block's own text,
		// which is also what the front end shows.
		getValues( { select, clientId, bindings } ) {
			const own = select( 'core/block-editor' ).getBlockAttributes( clientId ) || {};
			const values = {};
			for ( const [ attribute, binding ] of Object.entries( bindings ) ) {
				const key = binding?.args?.key;
				values[ attribute ] = ( key && data.values[ key ] ) || own[ attribute ] || '';
			}
			return values;
		},

		// Values are edited in Settings > Organisation, not inline.
		canUserEditValue() {
			return false;
		},

		// Lets the bindings UI in the block inspector list the fields.
		getFieldsList() {
			return Object.entries( data.fields ).map( ( [ key, label ] ) => ( {
				label,
				type: 'string',
				args: { key },
			} ) );
		},
	} );
} )( window.wp, window.studioKitOrg );
