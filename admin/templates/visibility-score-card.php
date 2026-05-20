<?php
/**
 * Visibility Score — main card, spec-conform (v1.4.0 spec).
 *
 * Layout:
 *   Header (title + refresh)
 *   Body: SVG dial left (180×100) | five sub-score bars right
 *   Footer: top-3 recommendations as boxes with action buttons
 *   Meta line: timestamp + source + learn-more link
 *
 * Total card height ~380–420px so file status, generator form and llms.txt URL list
 * remain visible in the same viewport.
 *
 * v1.5.0: Sub-score bars are now clickable — they jump to the detail page
 * with ?focus=... so the user lands on the right drilldown section.
 *
 * @package aiready-llms-txt-generator
 * @since   1.4.6
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$total       = (int) ( $score['total'] ?? 0 );
$tier        = $score['tier']  ?? 'critical';
$color       = $score['color'] ?? '#f87171';
$subs        = $score['subScores'] ?? [];
$recs        = $score['recommendations'] ?? [];
$source      = $score['source'] ?? 'local';
$computed_at = (int) ( $score['computed_at'] ?? time() );

$tier_label = [
	'excellent'       => __( 'Excellent AI visibility', 'aiready-llms-txt-generator' ),
	'good'            => __( 'Good — quick wins available', 'aiready-llms-txt-generator' ),
	'needs-attention' => __( 'Needs attention', 'aiready-llms-txt-generator' ),
	'critical'        => __( 'Critical issues', 'aiready-llms-txt-generator' ),
][ $tier ] ?? '';

$sub_meta = [
	'schemaOrg'         => [ 'label' => __( 'Schema.org Coverage', 'aiready-llms-txt-generator' ),  'weight' => '30%' ],
	'llmsTxtHealth'     => [ 'label' => __( 'llms.txt Health', 'aiready-llms-txt-generator' ),     'weight' => '25%' ],
	'crawlerAccess'     => [ 'label' => __( 'AI Crawler Access', 'aiready-llms-txt-generator' ),   'weight' => '15%' ],
	'contentQuality'    => [ 'label' => __( 'Content Quality', 'aiready-llms-txt-generator' ),     'weight' => '15%' ],
	'noindexCompliance' => [ 'label' => __( 'noindex Compliance', 'aiready-llms-txt-generator' ), 'weight' => '15%' ],
];

// Detail-page base URL for clickable sub-bars (v1.5.0)
$detail_base = admin_url( 'admin.php?page=aiready-llms-txt-generator-score' );

// SVG half-circle: viewBox 180×100, radius 70, center at (90, 85)
$radius          = 70;
$circumference   = pi() * $radius;
$progress_length = $circumference * ( $total / 100 );
$dasharray       = sprintf( '%.2f %.2f', $progress_length, $circumference );

$age_minutes = max( 1, (int) round( ( time() - $computed_at ) / 60 ) );
?>

<div class="llmstxt-card llmstxt-vscore" data-source="<?php echo esc_attr( $source ); ?>">

	<div class="lvc-head">
		<h2><?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?></h2>
		<span class="lvc-tier lvc-tier-<?php echo esc_attr( $tier ); ?>"><?php echo esc_html( $tier_label ); ?></span>
		<a href="<?php echo esc_url( $detail_base ); ?>" class="lvc-detail-link" title="<?php esc_attr_e( 'Open detail page', 'aiready-llms-txt-generator' ); ?>">
			<?php esc_html_e( 'Details →', 'aiready-llms-txt-generator' ); ?>
		</a>
		<button type="button" class="button button-secondary lvc-refresh" id="lvc-refresh-btn" title="<?php esc_attr_e( 'Refresh score', 'aiready-llms-txt-generator' ); ?>">
			<span class="dashicons dashicons-update" aria-hidden="true"></span>
			<span class="lvc-refresh-label"><?php esc_html_e( 'Refresh', 'aiready-llms-txt-generator' ); ?></span>
		</button>
	</div>

	<div class="lvc-body">
		<!-- Dial left -->
		<div class="lvc-dial">
			<?php /* translators: %d: total visibility score 0-100 */ ?>
			<svg viewBox="0 0 180 105" width="180" height="105" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Visibility score %d of 100', 'aiready-llms-txt-generator' ), $total ) ); ?>">
				<defs>
					<linearGradient id="lvc-grad-<?php echo esc_attr( $tier ); ?>" x1="0%" y1="0%" x2="100%" y2="0%">
						<stop offset="0%" stop-color="<?php echo esc_attr( $color ); ?>" stop-opacity="0.5"/>
						<stop offset="100%" stop-color="<?php echo esc_attr( $color ); ?>"/>
					</linearGradient>
				</defs>
				<path d="M 20 90 A 70 70 0 0 1 160 90" fill="none" stroke="#e6e8eb" stroke-width="12" stroke-linecap="round"/>
				<path d="M 20 90 A 70 70 0 0 1 160 90"
					fill="none"
					stroke="url(#lvc-grad-<?php echo esc_attr( $tier ); ?>)"
					stroke-width="12"
					stroke-linecap="round"
					stroke-dasharray="<?php echo esc_attr( $dasharray ); ?>"
					style="transition: stroke-dasharray 1s ease"/>
			</svg>
			<div class="lvc-dial-num"><?php echo esc_html( $total ); ?><span>/100</span></div>
		</div>

		<!-- Sub-score bars right (clickable since v1.5.0) -->
		<ul class="lvc-subs">
			<?php foreach ( $sub_meta as $key => $meta ) :
				$sub      = $subs[ $key ] ?? [];
				$score_v  = $sub['score'] ?? null;
				$is_pro   = $key === 'contentQuality' && $score_v === null;
				$bar_w    = $score_v === null ? 0 : (int) $score_v;
				$bar_col  = $score_v === null ? '#cbd2db' : LLMSTXT_Visibility_Score::tier_color( (int) $score_v );
				$href     = esc_url( $detail_base . '&focus=' . $key );
				?>
				<li class="lvc-sub<?php echo $is_pro ? ' lvc-sub-pro' : ''; ?>" data-key="<?php echo esc_attr( $key ); ?>">
					<a class="lvc-sub-link" href="<?php echo esc_url( $href ); ?>" title="<?php
						/* translators: %s = sub-score label */
						echo esc_attr( sprintf( __( 'View %s details →', 'aiready-llms-txt-generator' ), $meta['label'] ) );
					?>">
						<span class="lvc-sub-label"><?php echo esc_html( $meta['label'] ); ?></span>
						<span class="lvc-sub-weight"><?php echo esc_html( $meta['weight'] ); ?></span>
						<span class="lvc-sub-bar-wrap">
							<span class="lvc-sub-bar" style="width:<?php echo esc_attr( $bar_w ); ?>%; background:<?php echo esc_attr( $bar_col ); ?>"></span>
						</span>
						<span class="lvc-sub-num">
							<?php if ( $is_pro ) : ?>
								<span class="lvc-pro-badge"><?php esc_html_e( 'Pro', 'aiready-llms-txt-generator' ); ?></span>
							<?php else : ?>
								<?php echo esc_html( (int) $score_v ); ?>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php if ( ! empty( $recs ) ) : ?>
		<div class="lvc-recs">
			<div class="lvc-recs-head">💡 <?php esc_html_e( 'Most important recommendation', 'aiready-llms-txt-generator' ); ?> <a href="<?php echo esc_url( $detail_base ); ?>" class="lvc-recs-more"><?php esc_html_e( 'see all →', 'aiready-llms-txt-generator' ); ?></a></div>
			<ul>
				<?php foreach ( array_slice( $recs, 0, 1 ) as $rec ) :
					$sev    = $rec['severity'] ?? 'low';
					$action = $rec['action'] ?? [];
					?>
					<li class="lvc-rec lvc-rec-<?php echo esc_attr( $sev ); ?>">
						<span class="lvc-rec-text"><?php echo esc_html( $rec['title'] ?? '' ); ?></span>
						<?php if ( ! empty( $action['type'] ) ) :
							$btn_text = $action['text'] ?? __( 'Fix', 'aiready-llms-txt-generator' );
							if ( $action['type'] === 'link' ) : ?>
								<a class="button button-secondary" href="<?php echo esc_url( $action['href'] ?? '#' ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $btn_text ); ?> →</a>
							<?php elseif ( $action['type'] === 'plugin-action' ) : ?>
								<button type="button" class="button button-primary lvc-action" data-method="<?php echo esc_attr( $action['method'] ?? '' ); ?>"><?php echo esc_html( $btn_text ); ?></button>
							<?php elseif ( $action['type'] === 'show-snippet' ) : ?>
								<button type="button" class="button button-secondary lvc-snippet" data-snippet="<?php echo esc_attr( $action['snippet'] ?? '' ); ?>"><?php echo esc_html( $btn_text ); ?></button>
							<?php endif;
						endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="lvc-foot">
		<?php
		/* translators: %d = minutes since last update */
		printf( esc_html( _n( 'Updated %d minute ago', 'Updated %d minutes ago', $age_minutes, 'aiready-llms-txt-generator' ) ), (int) $age_minutes );
		?>
		· <?php echo $source === 'api' ? esc_html__( 'Pro API', 'aiready-llms-txt-generator' ) : esc_html__( 'local check', 'aiready-llms-txt-generator' ); ?>
		· <a href="<?php echo esc_url( $detail_base ); ?>"><?php esc_html_e( 'Open detail page →', 'aiready-llms-txt-generator' ); ?></a>
	</div>
</div>
