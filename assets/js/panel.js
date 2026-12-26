/**
 * Panel behaviour: tabs menu on phones, stacked tables, even cards in grids.
 */
( function () {
	'use strict';

	var MARK = 'tkgeek-ui-';

	/** The tabs bar: a container with at least two links. */
	function findTabs() {
		var bars = document.querySelectorAll( '.wrap [class*="-toolbar"], .wrap [class*="-tabs"], [class*="-wrap"] > [class*="-toolbar"], [class*="-wrap"] > [class*="-tabs"]' );
		for ( var i = 0; i < bars.length; i++ ) {
			if ( /-tab[\s-]|-action|-dropdown|-menu|-item|-btn/.test( ' ' + bars[ i ].className + ' ' ) ) {
				continue;
			}
			if ( bars[ i ].querySelectorAll( 'a' ).length >= 2 ) {
				return bars[ i ];
			}
		}
		return null;
	}

	/** On phones the tabs become a drop-down menu; the stylesheet shows or hides the button. */
	function tabsMenu() {
		var bar = findTabs();
		if ( ! bar || bar.classList.contains( MARK + 'elenco' ) ) {
			return;
		}
		var current = bar.querySelector( '[class*="-tab--active"], [class*="-tab-active"], .active, .is-active, .current, .nav-tab-active, [aria-current]' ) || bar.querySelector( 'a' );
		var button = document.createElement( 'button' );
		var title = document.createElement( 'span' );
		var label = document.createElement( 'span' );
		var arrow = document.createElement( 'span' );
		var icon = current.querySelector( '.dashicons, svg' );

		button.type = 'button';
		button.className = MARK + 'menu-apri';
		button.setAttribute( 'aria-expanded', 'false' );
		title.className = MARK + 'menu-titolo';
		label.className = MARK + 'menu-voce';
		arrow.className = MARK + 'menu-freccia dashicons dashicons-arrow-down-alt2';
		label.textContent = current.textContent.trim();
		if ( icon ) {
			title.appendChild( icon.cloneNode( true ) );
		}
		title.appendChild( label );
		button.appendChild( title );
		button.appendChild( arrow );
		bar.parentNode.insertBefore( button, bar );
		bar.classList.add( MARK + 'elenco' );

		button.addEventListener( 'click', function () {
			button.setAttribute( 'aria-expanded', bar.classList.toggle( MARK + 'aperto' ) ? 'true' : 'false' );
		} );
		document.addEventListener( 'click', function ( event ) {
			if ( ! bar.contains( event.target ) && ! button.contains( event.target ) ) {
				bar.classList.remove( MARK + 'aperto' );
				button.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	/** Gives each cell the name of its column, used when tables are stacked on phones. */
	function labelTables() {
		document.querySelectorAll( '.wrap table, [class$="-wrap"] table' ).forEach( function ( table ) {
			if ( table.closest( '.form-table' ) ) {
				return;
			}
			var heads = table.querySelectorAll( ':scope > thead > tr:last-child > *' );
			if ( heads.length < 2 ) {
				return;
			}
			table.classList.add( MARK + 'tabella' );
			table.querySelectorAll( ':scope > tbody > tr' ).forEach( function ( row ) {
				Array.prototype.forEach.call( row.children, function ( cell, i ) {
					if ( ! cell.hasAttribute( 'data-label' ) ) {
						cell.setAttribute( 'data-label', heads[ i ] ? heads[ i ].textContent.replace( /\s+/g, ' ' ).trim() : '' );
					}
				} );
			} );
		} );
	}

	/** Cards inside a grid or a flex row with a gap do not need their own bottom margin. */
	function evenCards() {
		document.querySelectorAll( '.tkgeek-ui [class*="-wrap"] [class*="-card"]' ).forEach( function ( card ) {
			var parent = card.parentElement;
			var style = getComputedStyle( parent );
			if ( ! /flex|grid/.test( style.display ) || ! ( parseFloat( style.rowGap ) > 0 ) ) {
				return;
			}
			card.classList.add( MARK + 'in-griglia' );
			if ( 0 === parseFloat( style.marginBottom ) ) {
				parent.classList.add( MARK + 'griglia-spazio' );
			}
		} );
	}

	function start() {
		evenCards();
		tabsMenu();
		labelTables();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
