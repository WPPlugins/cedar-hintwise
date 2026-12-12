/* Hintwise guide editor: filter the screen list. */
( function () {
	'use strict';
	document.addEventListener( 'input', function ( e ) {
		if ( ! e.target.classList || ! e.target.classList.contains( 'hintwise-filter' ) ) {
			return;
		}
		var q = e.target.value.trim().toLowerCase();
		var box = e.target.parentNode.querySelector( '.hintwise-screen-list' );
		if ( ! box ) {
			return;
		}
		box.querySelectorAll( 'fieldset' ).forEach( function ( fs ) {
			var any = false;
			fs.querySelectorAll( 'label' ).forEach( function ( l ) {
				var hit = ! q || l.textContent.toLowerCase().indexOf( q ) !== -1;
				l.classList.toggle( 'is-hidden', ! hit );
				any = any || hit;
			} );
			fs.classList.toggle( 'is-hidden', ! any );
		} );
	} );
}() );
