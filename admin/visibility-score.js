/**
 * Visibility Score interactions: refresh, expand/collapse, snippet modal, plugin-action buttons.
 * @since 1.4.0 (compact toggle introduced 1.4.3)
 */
( function ( $ ) {
	'use strict';

	$( function () {
		const $card = $( '.llmstxt-vscore' );
		if ( ! $card.length ) return;

		const ajaxUrl = ( window.llmstxtAdmin && window.llmstxtAdmin.ajaxUrl ) || ajaxurl;
		const nonce   = ( window.llmstxtAdmin && window.llmstxtAdmin.nonce )   || '';

		// Expand / collapse toggle
		$card.on( 'click', '.lvc-toggle', function ( e ) {
			e.preventDefault();
			const $c = $( this ).closest( '.llmstxt-vscore' );
			const expanded = $c.attr( 'data-expanded' ) === '1';
			$c.attr( 'data-expanded', expanded ? '0' : '1' );
			$( this ).attr( 'aria-expanded', expanded ? 'false' : 'true' );
		} );

		// Refresh button
		$card.on( 'click', '#lvc-refresh-btn', function ( e ) {
			e.preventDefault();
			const $btn = $( this );
			if ( $btn.hasClass( 'is-spinning' ) ) return;
			$btn.addClass( 'is-spinning' );

			$.post( ajaxUrl, { action: 'llmstxt_refresh_score', nonce: nonce } )
				.done( function ( resp ) {
					if ( resp && resp.success && resp.data && resp.data.html ) {
						$card.replaceWith( resp.data.html );
					} else {
						alert( ( resp && resp.data && resp.data.message ) || 'Refresh failed' );
						$btn.removeClass( 'is-spinning' );
					}
				} )
				.fail( function () {
					alert( 'Network error refreshing score.' );
					$btn.removeClass( 'is-spinning' );
				} );
		} );

		// Plugin-action: trigger generation, then refresh
		$card.on( 'click', '.lvc-action', function ( e ) {
			e.preventDefault();
			const $btn   = $( this );
			const method = $btn.data( 'method' );
			if ( method !== 'generate' || $btn.prop( 'disabled' ) ) return;
			const original = $btn.text();
			$btn.prop( 'disabled', true ).text( 'Generating…' );

			$.post( ajaxUrl, { action: 'llmstxt_generate', nonce: nonce } )
				.done( function ( resp ) {
					if ( resp && resp.success ) {
						$btn.text( '✓ Done' );
						setTimeout( function () { $( '#lvc-refresh-btn' ).trigger( 'click' ); }, 700 );
					} else {
						alert( ( resp && resp.data && resp.data.message ) || 'Generation failed' );
						$btn.prop( 'disabled', false ).text( original );
					}
				} )
				.fail( function () {
					alert( 'Network error during generation.' );
					$btn.prop( 'disabled', false ).text( original );
				} );
		} );

		// Snippet modal for robots.txt
		$card.on( 'click', '.lvc-snippet', function ( e ) {
			e.preventDefault();
			showSnippetModal( $( this ).data( 'snippet' ) || '' );
		} );

		function showSnippetModal( snippet ) {
			$( '.lvc-snippet-modal' ).remove();
			const $modal = $(
				'<div class="lvc-snippet-modal">' +
					'<div class="lvc-snippet-modal-inner">' +
						'<h3>Add to robots.txt</h3>' +
						'<p style="margin:0 0 14px;color:#646970;font-size:.9rem">Paste the snippet below into your <code>robots.txt</code> to allow AI crawlers:</p>' +
						'<pre></pre>' +
						'<div class="lvc-snippet-modal-actions">' +
							'<button type="button" class="button button-secondary lvc-modal-close">Close</button>' +
							'<button type="button" class="button button-primary lvc-modal-copy">Copy snippet</button>' +
						'</div>' +
					'</div>' +
				'</div>'
			);
			$modal.find( 'pre' ).text( snippet );
			$( 'body' ).append( $modal );
			$modal.on( 'click', function ( e ) {
				if ( e.target === this || $( e.target ).hasClass( 'lvc-modal-close' ) ) $modal.remove();
			} );
			$modal.find( '.lvc-modal-copy' ).on( 'click', function () {
				const $btn = $( this );
				const original = $btn.text();
				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( snippet ).then( function () {
						$btn.text( '✓ Copied!' );
						setTimeout( function () { $btn.text( original ); }, 1500 );
					} );
				} else {
					const ta = document.createElement( 'textarea' );
					ta.value = snippet; document.body.appendChild( ta ); ta.select();
					try { document.execCommand( 'copy' ); $btn.text( '✓ Copied!' ); } catch ( err ) {}
					document.body.removeChild( ta );
					setTimeout( function () { $btn.text( original ); }, 1500 );
				}
			} );
		}
	} );
} )( jQuery );