/* Hintwise help button + drawer. */
( function () {
	'use strict';
	var cfg = window.hintwisePanel || { i18n: {} };
	var root = document.getElementById( 'hintwise-help' );
	if ( ! root ) {
		return;
	}
	// Keep the drawer outside wrappers that may clip or transform it (block editor).
	document.body.appendChild( root );

	// A left-hand button sits next to the admin menu: follow its folded / full-screen state.
	function followLayout() {
		var b = document.body.classList;
		root.classList.toggle( 'hintwise-help--menu-folded', b.contains( 'folded' ) );
		root.classList.toggle( 'hintwise-help--fullscreen', b.contains( 'is-fullscreen-mode' ) );
	}
	followLayout();
	if ( window.MutationObserver ) {
		new MutationObserver( followLayout ).observe( document.body, { attributes: true, attributeFilter: [ 'class' ] } );
	}

	var button = root.querySelector( '.hintwise-help__button' );
	var drawer = root.querySelector( '.hintwise-drawer' );
	var list = root.querySelector( '.hintwise-drawer__list' );
	var results = root.querySelector( '.hintwise-drawer__results' );
	var input = root.querySelector( '#hintwise-drawer-search' );
	var timer = null;

	function esc( s ) {
		var d = document.createElement( 'div' );
		d.textContent = s;
		return d.innerHTML;
	}

	function showList() {
		root.querySelectorAll( '.hintwise-drawer__doc' ).forEach( function ( el ) {
			el.hidden = true;
		} );
		list.hidden = false;
	}

	function open( state ) {
		drawer.hidden = ! state;
		button.setAttribute( 'aria-expanded', state ? 'true' : 'false' );
		if ( state ) {
			root.classList.add( 'is-seen' );
			input.focus();
		}
	}

	button.addEventListener( 'click', function () {
		open( drawer.hidden );
	} );
	root.querySelector( '.hintwise-drawer__close' ).addEventListener( 'click', function () {
		open( false );
		button.focus();
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && ! drawer.hidden ) {
			open( false );
			button.focus();
		}
	} );

	root.addEventListener( 'click', function ( e ) {
		var o = e.target.closest( '.hintwise-drawer__open' );
		if ( o ) {
			var doc = root.querySelector( '.hintwise-drawer__doc[data-doc="' + o.getAttribute( 'data-doc' ) + '"]' );
			if ( doc ) {
				list.hidden = true;
				doc.hidden = false;
				doc.querySelector( '.hintwise-drawer__back' ).focus();
			}
			return;
		}
		if ( e.target.closest( '.hintwise-drawer__back' ) ) {
			showList();
		}
	} );

	input.addEventListener( 'input', function () {
		var q = input.value.trim();
		clearTimeout( timer );
		showList();
		if ( q.length < 2 ) {
			results.hidden = true;
			return;
		}
		results.hidden = false;
		results.innerHTML = '<p>' + esc( cfg.i18n.searching || '' ) + '</p>';
		timer = setTimeout( function () {
			var url = cfg.ajax + '?action=hintwise_search&nonce=' + encodeURIComponent( cfg.nonce ) + '&q=' + encodeURIComponent( q );
			fetch( url, { credentials: 'same-origin' } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( r ) {
					var hits = r && r.success ? r.data : [];
					if ( ! hits.length ) {
						results.innerHTML = '<p>' + esc( cfg.i18n.noResults || '' ) + '</p>';
						return;
					}
					results.innerHTML = '<ul>' + hits.map( function ( h ) {
						return '<li><a href="' + esc( h.url ) + '">' + esc( h.title ) + '</a><p>' + esc( h.excerpt ) + '</p></li>';
					} ).join( '' ) + '</ul>';
				} )
				.catch( function () {
					results.innerHTML = '';
				} );
		}, 250 );
	} );

	// Links can open the panel: ?hintwise_help=1, or ?hintwise_help=<guide ID> for one guide.
	var want = new URLSearchParams( window.location.search ).get( 'hintwise_help' );
	if ( want ) {
		open( true );
		var target = root.querySelector( '.hintwise-drawer__open[data-doc="' + parseInt( want, 10 ) + '"]' );
		if ( target ) {
			target.click();
		}
	}

	window.hintwiseHelp = { open: open };
}() );
