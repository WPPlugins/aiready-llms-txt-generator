<?php
/**
 * AI Visibility Score — Detail Page (Phase 2)
 *
 * Replaces the Phase-1 JSON-Dump with the full UI:
 *   - Header with dial + tier + 3 action buttons (Export JSON / CSV / Re-Crawl Pro)
 *   - 5 drilldown sections (Schema.org, llms.txt, Crawler, ContentQuality, noindex)
 *   - History sparkline (Pro)
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$total       = (int) ( $details['total'] ?? 0 );
$tier        = $details['tier']  ?? 'critical';
$color       = $details['color'] ?? '#f87171';
$source      = $details['source'] ?? 'local';
$plan        = $details['plan']   ?? ( $opts['pro_plan'] ?? 'free' );
$is_pro      = ( $mode === 'pro' && ! empty( $opts['pro_key'] ) );
$computed_at = (int) ( $details['computed_at'] ?? time() );
$age_minutes = max( 1, (int) round( ( time() - $computed_at ) / 60 ) );

$sub_scores  = $details['subScores'] ?? [];
$sub_details = $details['details']   ?? [];

// Half-circle dial (same geometry as main card, slightly larger)
$dial_radius        = 80;
$dial_circumference = pi() * $dial_radius;
$dial_progress      = $dial_circumference * ( $total / 100 );
$dial_dasharray     = sprintf( '%.2f %.2f', $dial_progress, $dial_circumference );

$tier_label = [
	'excellent'       => __( 'Excellent AI visibility', 'aiready-llms-txt-generator' ),
	'good'            => __( 'Good — quick wins available', 'aiready-llms-txt-generator' ),
	'needs-attention' => __( 'Needs attention', 'aiready-llms-txt-generator' ),
	'critical'        => __( 'Critical issues', 'aiready-llms-txt-generator' ),
][ $tier ] ?? '';

$weights = [
	'schemaOrg'         => '30%',
	'llmsTxtHealth'     => '25%',
	'crawlerAccess'     => '15%',
	'contentQuality'    => '15%',
	'noindexCompliance' => '15%',
];
?>

<div class="wrap llmstxt-wrap llmstxt-score-detail">

	<p class="lvc-breadcrumb">
		<a href="<?php echo esc_url( $main_page_url ); ?>" class="button-link">
			← <?php esc_html_e( 'LLMs.txt Settings', 'aiready-llms-txt-generator' ); ?>
		</a>
	</p>

	<!-- ─── Header ─── -->
	<div class="llmstxt-card lvc-detail-header">

		<div class="lvc-detail-header-dial">
			<svg viewBox="0 0 200 120" width="200" height="120" role="img" aria-label="<?php
				/* translators: %d = score */
				echo esc_attr( sprintf( __( 'Visibility score %d of 100', 'aiready-llms-txt-generator' ), $total ) );
			?>">
				<defs>
					<linearGradient id="lvc-detail-grad" x1="0%" y1="0%" x2="100%" y2="0%">
						<stop offset="0%" stop-color="<?php echo esc_attr( $color ); ?>" stop-opacity="0.5"/>
						<stop offset="100%" stop-color="<?php echo esc_attr( $color ); ?>"/>
					</linearGradient>
				</defs>
				<path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#e6e8eb" stroke-width="14" stroke-linecap="round"/>
				<path d="M 20 100 A 80 80 0 0 1 180 100"
					fill="none"
					stroke="url(#lvc-detail-grad)"
					stroke-width="14"
					stroke-linecap="round"
					stroke-dasharray="<?php echo esc_attr( $dial_dasharray ); ?>"/>
			</svg>
			<div class="lvc-detail-header-num"><?php echo esc_html( $total ); ?><span>/100</span></div>
		</div>

		<div class="lvc-detail-header-info">
			<h1><?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?></h1>
			<p class="lvc-detail-header-tier"><?php echo esc_html( $tier_label ); ?></p>
			<p class="lvc-detail-header-meta">
				<?php
				/* translators: %d = minutes */
				printf( esc_html( _n( 'Updated %d minute ago', 'Updated %d minutes ago', $age_minutes, 'aiready-llms-txt-generator' ) ), (int) $age_minutes );
				?>
				·
				<?php echo $source === 'api' ? esc_html__( 'Pro API', 'aiready-llms-txt-generator' ) : esc_html__( 'local check', 'aiready-llms-txt-generator' ); ?>
				·
				<?php echo esc_html( ucfirst( $plan ) ); ?>
			</p>
		</div>

		<div class="lvc-detail-header-actions">
			<a href="<?php echo esc_url( $export_json_url ); ?>" class="button" download="visibility-score-<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>.json">
				<span class="dashicons dashicons-download"></span>
				<?php esc_html_e( 'Export JSON', 'aiready-llms-txt-generator' ); ?>
			</a>
			<a href="<?php echo esc_url( $export_csv_url ); ?>" class="button" download="visibility-score-<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>.zip">
				<span class="dashicons dashicons-download"></span>
				<?php esc_html_e( 'Export CSV (ZIP)', 'aiready-llms-txt-generator' ); ?>
			</a>
			<?php if ( $is_pro ) : ?>
				<button type="button" id="lvc-recrawl-btn" class="button button-primary" <?php disabled( ! $recrawl['can_recrawl'] ); ?> data-cooldown="<?php echo (int) $recrawl['seconds_remaining']; ?>">
					<span class="dashicons dashicons-update"></span>
					<?php if ( $recrawl['can_recrawl'] ) : ?>
						<?php esc_html_e( 'Re-Crawl now', 'aiready-llms-txt-generator' ); ?>
					<?php else :
						$mins = (int) ceil( $recrawl['seconds_remaining'] / 60 );
						/* translators: %d = minutes */
						echo esc_html( sprintf( __( 'Available in %d min', 'aiready-llms-txt-generator' ), $mins ) );
					endif; ?>
				</button>
			<?php else : ?>
				<button type="button" class="button" disabled title="<?php esc_attr_e( 'Re-Crawl is a Pro feature', 'aiready-llms-txt-generator' ); ?>">
					<span class="dashicons dashicons-lock"></span>
					<?php esc_html_e( 'Re-Crawl (Pro)', 'aiready-llms-txt-generator' ); ?>
				</button>
			<?php endif; ?>
		</div>
	</div>

	<!-- ─── Drilldown sections ─── -->

	<?php
	// Schema.org
	$sub    = $sub_scores['schemaOrg']  ?? [];
	$rows   = $sub_details['schemaOrg'] ?? [];
	$weight = $weights['schemaOrg'];
	include __DIR__ . '/score-detail-section-schema.php';

	// llms.txt Health
	$sub    = $sub_scores['llmsTxtHealth']  ?? [];
	$checks = $sub_details['llmsTxtHealth'] ?? [];
	$weight = $weights['llmsTxtHealth'];
	include __DIR__ . '/score-detail-section-llmstxt.php';

	// Crawler Access
	$sub    = $sub_scores['crawlerAccess']  ?? [];
	$detail = $sub_details['crawlerAccess'] ?? [];
	$weight = $weights['crawlerAccess'];
	include __DIR__ . '/score-detail-section-crawler.php';

	// Content Quality (Pro)
	$sub    = $sub_scores['contentQuality']  ?? [];
	$detail = $sub_details['contentQuality'] ?? null;
	$weight = $weights['contentQuality'];
	include __DIR__ . '/score-detail-section-content.php';

	// noindex Compliance
	$sub    = $sub_scores['noindexCompliance']  ?? [];
	$rows   = $sub_details['noindexCompliance'] ?? [];
	$weight = $weights['noindexCompliance'];
	include __DIR__ . '/score-detail-section-noindex.php';

	// History Sparkline
	include __DIR__ . '/score-detail-history.php';
	?>

</div>
