let blocks = GUTENTOR_BLOCKS.status;

if( typeof wp.blocks.unregisterBlockType !== "undefined" ){
	Object.keys( blocks ).map( function( key ){
		if( blocks[ key ] === 'disabled' ){
			wp.blocks.unregisterBlockType( 'gutentor/' + key );
		}
	});
}