/**
 * Visibility Score interactions: refresh, snippet modal, plugin-action buttons.
 * @since 1.4.0 (cleaned up 1.4.4 — no more toggle, card always shows full content)
 */
( function ( $ ) {
	'use strict';

	$( function () {
		const $card = $( '.llmstxt-vscore' );
		if ( ! $card.length ) return;

		const ajaxUrl = ( window.llmstxtAdmin && window.llmstxtAdmin.ajaxUrl ) || ajaxurl;
		const nonce   = ( window.llmstxtAdmin && window.llmstxtAdmin.nonce )   || '';

		// v1.5.3: Refresh — now a real button with text label, swap label during loading
		function refreshScore( $btn, $labelEl, loadingText ) {
			if ( $btn.hasClass( 'is-spinning' ) ) return;
			const originalLabel = $labelEl.length ? $labelEl.text() : '';
			$btn.addClass( 'is-spinning' ).prop( 'disabled', true );
			if ( $labelEl.length ) $labelEl.text( loadingText );

			$.post( ajaxUrl, { action: 'llmstxt_refresh_score', nonce: nonce } )
				.done( function ( resp ) {
					if ( resp && resp.success && resp.data && resp.data.html ) {
						// Replace the entire card (top button is inside the card)
						$( '.llmstxt-vscore' ).replaceWith( resp.data.html );
						// Reset bottom button if it exists (it's outside the card)
						const $bottomBtn = $( '#llmstxt-bottom-refresh-btn' );
						if ( $bottomBtn.length ) {
							$bottomBtn.removeClass( 'is-spinning' ).prop( 'disabled', false );
							$bottomBtn.find( '.llmstxt-bottom-refresh__label' ).text( originalLabel || 'Refresh Score' );
						}
					} else {
						alert( ( resp && resp.data && resp.data.message ) || 'Refresh failed' );
						$btn.removeClass( 'is-spinning' ).prop( 'disabled', false );
						if ( $labelEl.length ) $labelEl.text( originalLabel );
					}
				} )
				.fail( function () {
					alert( ( window.llmstxtAdmin && llmstxtAdmin.strings && llmstxtAdmin.strings.netErrScore ) || 'Network error refreshing score.' );
					$btn.removeClass( 'is-spinning' ).prop( 'disabled', false );
					if ( $labelEl.length ) $labelEl.text( originalLabel );
				} );
		}

		// Top refresh button (inside score card)
		$( document ).on( 'click', '#lvc-refresh-btn', function ( e ) {
			e.preventDefault();
			const $btn = $( this );
			refreshScore( $btn, $btn.find( '.lvc-refresh-label' ), 'Refreshing…' );
		} );

		// v1.5.3: Bottom refresh button (outside score card, at end of main column)
		$( document ).on( 'click', '#llmstxt-bottom-refresh-btn', function ( e ) {
			e.preventDefault();
			const $btn = $( this );
			refreshScore( $btn, $btn.find( '.llmstxt-bottom-refresh__label' ), 'Refreshing…' );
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
					alert( ( window.llmstxtAdmin && llmstxtAdmin.strings && llmstxtAdmin.strings.netErrGenerate ) || 'Network error during generation.' );
					$btn.prop( 'disabled', false ).text( original );
				} );
		} );

		// Snippet modal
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