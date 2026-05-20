<?php
/**
 * AI Visibility Score — Loading Skeleton
 *
 * Shown when the details cache is empty or stale (15-min TTL).
 * JavaScript (score-detail.js) detects the .llmstxt-score-loading marker,
 * fires the llmstxt_refresh_score_details AJAX call, then reloads the page
 * to render the full detail view.
 *
 * Expects: $main_page_url
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.5
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="wrap llmstxt-wrap llmstxt-score-detail llmstxt-score-loading">

	<p class="lvc-breadcrumb">
		<a href="<?php echo esc_url( $main_page_url ); ?>" class="button-link">
			← <?php esc_html_e( 'LLMs.txt Settings', 'aiready-llms-txt-generator' ); ?>
		</a>
	</p>

	<div class="llmstxt-card lvc-loading-card" role="status" aria-live="polite">

		<div class="lvc-loading-spinner" aria-hidden="true">
			<svg viewBox="0 0 50 50" width="64" height="64">
				<circle cx="25" cy="25" r="20" fill="none" stroke="#e6e8eb" stroke-width="5"/>
				<circle cx="25" cy="25" r="20" fill="none" stroke="#2271b1" stroke-width="5"
					stroke-linecap="round" stroke-dasharray="80 200"
					transform="rotate(-90 25 25)" class="lvc-loading-arc"/>
			</svg>
		</div>

		<h1 class="lvc-loading-title">
			<?php esc_html_e( 'Computing AI Visibility Score…', 'aiready-llms-txt-generator' ); ?>
		</h1>

		<p class="lvc-loading-message" id="lvc-loading-message">
			<?php esc_html_e( 'Analyzing your Schema.org markup, llms.txt health, AI crawler access and noindex compliance. This usually takes 10–30 seconds on the first run.', 'aiready-llms-txt-generator' ); ?>
		</p>

		<div class="lvc-loading-progress">
			<div class="lvc-loading-bar"><div class="lvc-loading-bar-fill"></div></div>
			<p class="lvc-loading-step" id="lvc-loading-step">
				<?php esc_html_e( 'Starting…', 'aiready-llms-txt-generator' ); ?>
			</p>
		</div>

		<noscript>
			<div class="notice notice-warning inline" style="margin-top:24px">
				<p><?php esc_html_e( 'JavaScript is required to load the AI Visibility Score details. Please enable JavaScript and reload this page.', 'aiready-llms-txt-generator' ); ?></p>
			</div>
		</noscript>

		<p class="lvc-loading-hint">
			<?php esc_html_e( 'The page will reload automatically when the score is ready.', 'aiready-llms-txt-generator' ); ?>
		</p>
	</div>

	<!-- Skeleton placeholders for the sub-score sections (greyed out) -->
	<div class="lvc-loading-skeleton" aria-hidden="true">
		<div class="lvc-skeleton-section"></div>
		<div class="lvc-skeleton-section"></div>
		<div class="lvc-skeleton-section"></div>
	</div>

</div>