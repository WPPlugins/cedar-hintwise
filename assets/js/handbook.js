/* Hintwise Site Guide: instant search and print. */
( function () {
	'use strict';
	var cfg = window.hintwiseBook || { index: [], i18n: {} };
	var input = document.getElementById( 'hintwise-search' );
	var results = document.getElementById( 'hintwise-results' );
	var view = document.getElementById( 'hintwise-view' );

	function esc( s ) {
		var d = document.createElement( 'div' );
		d.textContent = s;
		return d.innerHTML;
	}

	function highlight( text, terms ) {
		var out = esc( text );
		terms.forEach( function ( t ) {
			if ( t.length < 2 ) {
				return;
			}
			var re = new RegExp( '(' + t.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ) + ')', 'gi' );
			out = out.replace( re, '<mark>$1</mark>' );
		} );
		return out;
	}

	function search( q ) {
		var terms = q.toLowerCase().split( /\s+/ ).filter( Boolean );
		var hits = [];
		cfg.index.forEach( function ( d ) {
			var title = d.title.toLowerCase();
			var text = d.text.toLowerCase();
			var score = 0;
			for ( var i = 0; i < terms.length; i++ ) {
				var inT = title.indexOf( terms[ i ] ) !== -1;
				var inX = text.indexOf( terms[ i ] ) !== -1;
				if ( ! inT && ! inX ) {
					return;
				}
				score += ( inT ? 5 : 0 ) + ( inX ? 1 : 0 );
			}
			var at = Math.max( 0, text.indexOf( terms[ 0 ] ) - 50 );
			hits.push( { d: d, score: score, snip: ( at ? '…' : '' ) + d.text.substr( at, 180 ) + '…' } );
		} );
		hits.sort( function ( a, b ) {
			return b.score - a.score;
		} );
		return { hits: hits, terms: terms };
	}

	if ( input && results && view ) {
		input.addEventListener( 'input', function () {
			var q = input.value.trim();
			if ( q.length < 2 ) {
				results.hidden = true;
				view.hidden = false;
				return;
			}
			var r = search( q );
			var html = '<p><strong>' + esc( ( cfg.i18n.results || '%d' ).replace( '%d', r.hits.length ) ) + '</strong></p>';
			if ( ! r.hits.length ) {
				html += '<p>' + esc( cfg.i18n.noResults || '' ) + '</p>';
			} else {
				html += '<ul>' + r.hits.slice( 0, 25 ).map( function ( h ) {
					return '<li><a href="' + esc( h.d.url ) + '">' + highlight( h.d.title, r.terms ) + '</a><p>' + highlight( h.snip, r.terms ) + '</p></li>';
				} ).join( '' ) + '</ul>';
			}
			results.innerHTML = html;
			results.hidden = false;
			view.hidden = true;
		} );
		input.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				input.value = '';
				input.dispatchEvent( new Event( 'input' ) );
			}
		} );
	}

	// Print only the guide (or the Pro handover pack): copy it into a hidden frame with Hintwise's
	// own styles and print that frame, so no print CSS has to hide or restyle the WordPress admin.
	function printPart( el ) {
		var css = '';
		document.querySelectorAll( 'link[rel="stylesheet"]' ).forEach( function ( l ) {
			if ( /^(hintwise-|wp-block-library)/.test( l.id || '' ) || /dashicons/.test( l.href || '' ) ) {
				css += '<link rel="stylesheet" href="' + esc( l.href ) + '">';
			}
		} );
		var accent = window.getComputedStyle( el ).getPropertyValue( '--hintwise-accent' ).trim();
		accent = /^#[0-9a-f]{3,8}$/i.test( accent ) ? accent : '';
		var frame = document.createElement( 'iframe' );
		frame.setAttribute( 'aria-hidden', 'true' );
		frame.tabIndex = -1;
		frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
		frame.onload = function () {
			var w = frame.contentWindow;
			var done = function () {
				if ( frame.parentNode ) {
					frame.parentNode.removeChild( frame );
				}
			};
			w.addEventListener( 'afterprint', function () {
				setTimeout( done, 100 );
			} );
			setTimeout( done, 120000 );
			w.focus();
			w.print();
		};
		frame.srcdoc = '<!doctype html><html><head><meta charset="utf-8"><title>' + esc( document.title ) + '</title>' + css + '</head>' +
			'<body style="margin:0;background:#fff"><div class="hintwise-print-root"' + ( accent ? ' style="--hintwise-accent:' + accent + '"' : '' ) + '>' + el.outerHTML + '</div></body></html>';
		document.body.appendChild( frame );
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest ? e.target.closest( '.hintwise-print' ) : null;
		if ( ! btn ) {
			return;
		}
		var sel = btn.getAttribute( 'data-hintwise-print' );
		var el = sel ? document.querySelector( sel ) : btn.closest( '.hintwise-doc' );
		if ( el ) {
			printPart( el );
		}
	} );
}() );
