/**
 * AI Visibility Score Detail Page — JavaScript
 *
 * Handles:
 *  - Snippet copy buttons
 *  - Plugin actions (re-generate, etc.)
 *  - Force re-crawl with cooldown
 *  - Auto-scroll to ?focus=... section
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 */
( function( $ ) {
	'use strict';

	$( function() {
		const config = window.llmstxtAdmin || {};
		const ajaxUrl = config.ajaxUrl || ajaxurl;
		const nonce = config.nonce || '';
		const strings = config.strings || {};

		// ─── v1.5.5: Loading skeleton handler ────────────────────────
		// When server rendered the loading skeleton (cache miss), fetch
		// the details via AJAX and reload the page on success.
		if ( document.body.classList.contains( 'llmstxt-score-loading' )
			|| $( '.llmstxt-score-loading' ).length ) {

			const $msg  = $( '#lvc-loading-message' );
			const $step = $( '#lvc-loading-step' );

			// Cycle through informative step messages while the AJAX call runs.
			// v1.6.0: localized via wp_localize_script for i18n support.
			const steps = ( typeof llmstxtAdmin !== 'undefined' && llmstxtAdmin.strings && llmstxtAdmin.strings.loadingSteps )
				? llmstxtAdmin.strings.loadingSteps
				: [
					'Checking Schema.org markup on sample products…',
					'Reading llms.txt and llms-full.txt…',
					'Probing AI crawler access (GPTBot, Claude, Perplexity)…',
					'Auditing content quality (Pro)…',
					'Compiling noindex compliance report…',
					'Almost done…'
				];
			let stepIdx = 0;
			const cycleSteps = setInterval( function() {
				stepIdx = Math.min( stepIdx + 1, steps.length - 1 );
				$step.fadeOut( 200, function() { $( this ).text( steps[ stepIdx ] ).fadeIn( 200 ); } );
			}, 4500 );
			// Show first step immediately
			$step.text( steps[ 0 ] );

			$.post( ajaxUrl, {
				action: 'llmstxt_refresh_score_details',
				nonce: nonce
			} ).done( function( response ) {
				clearInterval( cycleSteps );
				if ( response && response.success ) {
					// Brief success indicator before reload
					$step.text( strings.success || 'Done!' );
					$msg.text( strings.loadingDetail || 'Loading detail view…' );
					setTimeout( function() {
						window.location.reload();
					}, 600 );
				} else {
					const errMsg = ( response && response.data && response.data.message )
						|| ( strings.error || 'Error' );
					$step.text( errMsg );
					$msg.text( strings.reloadRetry || 'Please reload the page to retry.' );
					$( '.lvc-loading-bar-fill' ).css( 'animation', 'none' )
						.css( 'background', '#dc3232' );
				}
			} ).fail( function( xhr ) {
				clearInterval( cycleSteps );
				let errMsg = strings.networkError || 'Network error';
				if ( xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message ) {
					errMsg = xhr.responseJSON.data.message;
				}
				$step.text( errMsg );
				$msg.text( strings.reloadRetry || 'Please reload the page to retry.' );
				$( '.lvc-loading-bar-fill' ).css( 'animation', 'none' )
					.css( 'background', '#dc3232' );
			} );

			return; // Skip rest of detail-page handlers — they have nothing to bind to here.
		}

		// ─── Auto-scroll to ?focus=... ────────────────────────────────
		const params = new URLSearchParams( window.location.search );
		const focusKey = params.get( 'focus' );
		if ( focusKey ) {
			const target = document.getElementById( 'sub-' + focusKey );
			if ( target ) {
				setTimeout( function() {
					target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}, 200 );
			}
		}

		// ─── Snippet copy ────────────────────────────────────────────
		$( document ).on( 'click', '.lvc-snippet-copy', function( e ) {
			e.preventDefault();
			const $btn = $( this );
			const snippet = $btn.attr( 'data-snippet' ) || '';
			if ( ! snippet ) return;

			const original = $btn.html();

			// Try modern clipboard API first, fallback to textarea hack
			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( snippet ).then( function() {
					showCopied( $btn, original );
				} ).catch( function() {
					fallbackCopy( snippet );
					showCopied( $btn, original );
				} );
			} else {
				fallbackCopy( snippet );
				showCopied( $btn, original );
			}
		} );

		function fallbackCopy( text ) {
			const ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			document.body.appendChild( ta );
			ta.select();
			try { document.execCommand( 'copy' ); } catch ( err ) {}
			document.body.removeChild( ta );
		}

		function showCopied( $btn, original ) {
			const copiedText = strings.copied || 'Copied!';
			$btn.addClass( 'lvc-copied' ).html( '<span class="dashicons dashicons-yes"></span> ' + copiedText );
			setTimeout( function() {
				$btn.removeClass( 'lvc-copied' ).html( original );
			}, 2000 );
		}

		// ─── Plugin actions (re-generate, etc.) ─────────────────────
		$( document ).on( 'click', '.lvc-action', function( e ) {
			e.preventDefault();
			const $btn = $( this );
			const method = $btn.attr( 'data-method' );
			if ( method !== 'generate' ) return;

			const original = $btn.text();
			$btn.prop( 'disabled', true ).text( strings.generating || 'Generating…' );

			$.post( ajaxUrl, {
				action: 'llmstxt_generate',
				nonce: nonce
			} ).done( function( response ) {
				if ( response && response.success ) {
					$btn.text( strings.success || 'Done!' );
					setTimeout( function() {
						window.location.reload();
					}, 800 );
				} else {
					$btn.text( strings.error || 'Error' );
					setTimeout( function() {
						$btn.prop( 'disabled', false ).text( original );
					}, 2000 );
				}
			} ).fail( function() {
				$btn.text( strings.networkError || 'Network error' );
				setTimeout( function() {
					$btn.prop( 'disabled', false ).text( original );
				}, 2000 );
			} );
		} );

		// ─── Force Re-Crawl (Pro) ────────────────────────────────────
		const $recrawlBtn = $( '#lvc-recrawl-btn' );
		if ( $recrawlBtn.length ) {
			// Live cooldown countdown if button is disabled at page load
			let cooldown = parseInt( $recrawlBtn.attr( 'data-cooldown' ) || '0', 10 );
			if ( cooldown > 0 ) {
				const tick = function() {
					cooldown -= 60;
					if ( cooldown <= 0 ) {
						$recrawlBtn.prop( 'disabled', false ).html(
							'<span class="dashicons dashicons-update"></span> ' +
							( strings.recrawlReady || 'Re-Crawl now' )
						);
					} else {
						const mins = Math.ceil( cooldown / 60 );
						const fmt = ( strings.cooldownLeft || 'Available in %s min' ).replace( '%s', mins );
						$recrawlBtn.html( '<span class="dashicons dashicons-update"></span> ' + fmt );
						setTimeout( tick, 60000 );
					}
				};
				setTimeout( tick, 60000 );
			}

			$recrawlBtn.on( 'click', function( e ) {
				e.preventDefault();
				if ( $recrawlBtn.prop( 'disabled' ) ) return;

				const original = $recrawlBtn.html();
				$recrawlBtn
					.prop( 'disabled', true )
					.html( '<span class="dashicons dashicons-update lvc-spin"></span> ' + ( strings.recrawling || 'Re-crawling…' ) );

				$.post( ajaxUrl, {
					action: 'llmstxt_force_recrawl',
					nonce: nonce
				} ).done( function( response ) {
					if ( response && response.success ) {
						// Reload to render fresh data
						window.location.reload();
					} else {
						const msg = ( response && response.data && response.data.message ) || ( strings.error || 'Error' );
						$recrawlBtn.html( '<span class="dashicons dashicons-warning"></span> ' + msg );
						setTimeout( function() {
							$recrawlBtn.html( original );
							// Stay disabled if it was a cooldown error
							if ( ! ( response && response.data && response.data.seconds_remaining ) ) {
								$recrawlBtn.prop( 'disabled', false );
							}
						}, 3000 );
					}
				} ).fail( function( xhr ) {
					let msg = strings.networkError || 'Network error';
					if ( xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message ) {
						msg = xhr.responseJSON.data.message;
					}
					$recrawlBtn.html( '<span class="dashicons dashicons-warning"></span> ' + msg );
					setTimeout( function() {
						$recrawlBtn.prop( 'disabled', false ).html( original );
					}, 3000 );
				} );
			} );
		}
	} );

	// Tiny spin animation for the recrawl icon
	const css = '@keyframes lvc-spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}.lvc-spin{display:inline-block;animation:lvc-spin 1s linear infinite}';
	const style = document.createElement( 'style' );
	style.appendChild( document.createTextNode( css ) );
	document.head.appendChild( style );

} )( jQuery );
