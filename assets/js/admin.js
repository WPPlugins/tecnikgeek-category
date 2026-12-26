/* tecnikgeek-category — grid editor. */
( function ( $ ) {
	'use strict';

	var T = window.tkgeekCgData || {};
	var L = T.i18n || {};

	function replaceAll( str, find, repl ) {
		return String( str ).split( find ).join( repl );
	}

	function renumberChildren( $item ) {
		var i = $item.data( 'index' );
		$item.find( '.tecnikgeek-category-child-tags .tecnikgeek-category-tag' ).each( function ( c ) {
			var $inp = $( this ).find( 'input[type="hidden"]' );
			var name = $inp.attr( 'name' );
			if ( name ) {
				$inp.attr( 'name', name.replace( /\[items\]\[\d+\]\[children\]\[\d+\]\[term_id\]/, '[items][' + i + '][children][' + c + '][term_id]' ) );
			}
		} );
	}

	function renumberItems() {
		$( '#tecnikgeek-category-items .tecnikgeek-category-item' ).each( function ( idx ) {
			var $item = $( this );
			$item.attr( 'data-index', idx ).data( 'index', idx );
			$item.find( 'input, select, textarea' ).each( function () {
				var n = $( this ).attr( 'name' );
				if ( n ) {
					$( this ).attr( 'name', n.replace( /\[items\]\[\d+\]/, '[items][' + idx + ']' ) );
				}
			} );
			renumberChildren( $item );
		} );
	}

	function showResults( $box, terms, onPick ) {
		$box.empty();
		if ( ! terms || ! terms.length ) {
			$( '<div class="tecnikgeek-category-no-results"></div>' ).text( L.notFound ).appendTo( $box );
		} else {
			terms.forEach( function ( t ) {
				$( '<button type="button"></button>' )
					.text( t.name + ' (ID ' + t.id + ')' )
					.on( 'click', function () {
						onPick( t );
						$box.hide();
					} )
					.appendTo( $box );
			} );
		}
		$box.show();
	}

	function fetchTerms( tax, q, cb ) {
		$.get( T.ajaxUrl, { action: 'tkgeek_cg_terms', nonce: T.nonce, tax: tax, q: q } )
			.done( function ( resp ) {
				cb( resp && resp.success ? resp.data.terms || [] : [] );
			} )
			.fail( function () {
				cb( [] );
			} );
	}

	function searchBox( $item, inputSel, resultsSel, onPick ) {
		var timer = null;
		$item.on( 'input', inputSel, function () {
			var q = $( this ).val();
			var tax = $item.find( '.tecnikgeek-category-tax' ).val() || T.defaultTax;
			var $res = $item.find( resultsSel );
			clearTimeout( timer );
			timer = setTimeout( function () {
				if ( ! q ) {
					$res.hide();
					return;
				}
				fetchTerms( tax, q, function ( terms ) {
					showResults( $res, terms, onPick );
				} );
			}, 200 );
		} );
	}

	function bindItem( $item ) {
		$item.on( 'click', '.tecnikgeek-category-upload', function () {
			var frame = wp.media( {
				title: L.selectImage,
				button: { text: L.useImage },
				multiple: false,
				library: { type: 'image' }
			} );
			frame.on( 'select', function () {
				var att = frame.state().get( 'selection' ).first().toJSON();
				$item.find( '.tecnikgeek-category-img-id' ).val( att.id || 0 );
				$item.find( '.tecnikgeek-category-img-url' ).val( att.url || '' );
			} );
			frame.open();
		} );

		$item.on( 'click', '.tecnikgeek-category-clear', function () {
			$item.find( '.tecnikgeek-category-img-id' ).val( 0 );
			$item.find( '.tecnikgeek-category-img-url' ).val( '' );
		} );

		/* An address typed by hand replaces the image chosen from Media. */
		$item.on( 'input', '.tecnikgeek-category-img-url', function () {
			$item.find( '.tecnikgeek-category-img-id' ).val( 0 );
		} );

		$item.on( 'click', '.tecnikgeek-category-remove', function () {
			$item.remove();
			renumberItems();
		} );

		searchBox( $item, '.tecnikgeek-category-term-search', '.tecnikgeek-category-term-results', function ( t ) {
			var label = t.name + ' (ID ' + t.id + ')';
			$item.find( '.tecnikgeek-category-term-id' ).val( t.id );
			$item.find( '.tecnikgeek-category-item-title' ).text( label );
			$item.find( '.tecnikgeek-category-term-selected' ).text( label );
		} );

		$item.on( 'change', '.tecnikgeek-category-use-children', function () {
			$item.find( '.tecnikgeek-category-children' ).toggleClass( 'tecnikgeek-category-hidden', this.checked );
		} );

		searchBox( $item, '.tecnikgeek-category-child-search', '.tecnikgeek-category-child-results', function ( t ) {
			if ( $item.find( '.tecnikgeek-category-tag[data-term-id="' + t.id + '"]' ).length ) {
				return;
			}
			var tpl = $( '#tecnikgeek-category-child-template' ).html();
			tpl = replaceAll( tpl, '__ID__', String( parseInt( t.id, 10 ) ) );
			tpl = replaceAll( tpl, '__NAME__', $( '<div>' ).text( t.name ).html() );
			tpl = replaceAll( tpl, '__I__', String( $item.data( 'index' ) ) );
			tpl = replaceAll( tpl, '__C__', String( $item.find( '.tecnikgeek-category-child-tags .tecnikgeek-category-tag' ).length ) );
			$item.find( '.tecnikgeek-category-child-tags' ).append( tpl );
			renumberChildren( $item );
		} );

		$item.on( 'click', '.tecnikgeek-category-tag-x', function () {
			$( this ).closest( '.tecnikgeek-category-tag' ).remove();
			renumberChildren( $item );
		} );
	}

	$( function () {
		$( '#tecnikgeek-category-items' ).sortable( {
			handle: '.tecnikgeek-category-handle',
			update: renumberItems
		} );

		$( '#tecnikgeek-category-items .tecnikgeek-category-item' ).each( function () {
			bindItem( $( this ) );
		} );

		$( '#tecnikgeek-category-add' ).on( 'click', function () {
			var next = $( '#tecnikgeek-category-items .tecnikgeek-category-item' ).length;
			var html = $( '#tecnikgeek-category-item-template' ).html();
			html = replaceAll( html, '[items][9999]', '[items][' + next + ']' );
			html = replaceAll( html, 'data-index="9999"', 'data-index="' + next + '"' );
			var $node = $( html );
			$( '#tecnikgeek-category-items' ).append( $node );
			bindItem( $node );
			renumberItems();
		} );

		$( document ).on( 'click', function ( e ) {
			if ( ! $( e.target ).closest( '.tecnikgeek-category-term-picker' ).length ) {
				$( '.tecnikgeek-category-term-results' ).hide();
			}
			if ( ! $( e.target ).closest( '.tecnikgeek-category-child-picker' ).length ) {
				$( '.tecnikgeek-category-child-results' ).hide();
			}
		} );
	} );
}( jQuery ) );
