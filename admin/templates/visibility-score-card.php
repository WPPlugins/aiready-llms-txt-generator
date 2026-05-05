<?php
/**
 * Visibility Score card template.
 *
 * Expected vars:
 *   $score (array) result of LLMSTXT_Visibility_Score::get()
 *
 * @package aiready-llms-txt-generator
 * @since   1.4.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$total       = (int) ( $score['total'] ?? 0 );
$tier        = $score['tier']  ?? 'critical';
$color       = $score['color'] ?? '#f87171';
$subs        = $score['subScores'] ?? [];
$recs        = $score['recommendations'] ?? [];
$plan        = $score['plan'] ?? ( $score['metadata']['plan'] ?? 'free' );
$source      = $score['source'] ?? 'local';
$computed_at = (int) ( $score['computed_at'] ?? time() );

$tier_label = [
	'excellent'       => __( 'Excellent AI visibility', 'aiready-llms-txt-generator' ),
	'good'            => __( 'Good — quick wins available', 'aiready-llms-txt-generator' ),
	'needs-attention' => __( 'Needs attention', 'aiready-llms-txt-generator' ),
	'critical'        => __( 'Critical issues', 'aiready-llms-txt-generator' ),
][ $tier ] ?? '';

// SVG dial geometry. Half-circle (180°), radius=70.
$radius           = 70;
$circumference    = pi() * $radius;          // half circle
$progress_length  = $circumference * ( $total / 100 );
$dasharray        = sprintf( '%.2f %.2f', $progress_length, $circumference );

$sub_meta = [
	'schemaOrg'         => [ 'label' => __( 'Schema.org Coverage', 'aiready-llms-txt-generator' ),  'weight' => '30%' ],
	'llmsTxtHealth'     => [ 'label' => __( 'llms.txt Health', 'aiready-llms-txt-generator' ),     'weight' => '25%' ],
	'crawlerAccess'     => [ 'label' => __( 'AI Crawler Access', 'aiready-llms-txt-generator' ),   'weight' => '15%' ],
	'contentQuality'    => [ 'label' => __( 'Content Quality', 'aiready-llms-txt-generator' ),     'weight' => '15%' ],
	'noindexCompliance' => [ 'label' => __( 'noindex Compliance', 'aiready-llms-txt-generator' ), 'weight' => '15%' ],
];

$sev_color = [ 'high' => '#f87171', 'medium' => '#f59e0b', 'low' => '#60a5fa' ];
?>

<div class="llmstxt-visibility-card" data-source="<?php echo esc_attr( $source ); ?>">
	<div class="lvc-head">
		<h2><?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?></h2>
		<div class="lvc-head-meta">
			<span class="lvc-tier lvc-tier-<?php echo esc_attr( $tier ); ?>"><?php echo esc_html( $tier_label ); ?></span>
			<button type="button" class="button button-link lvc-refresh" id="lvc-refresh-btn" title="<?php esc_attr_e( 'Refresh score', 'aiready-llms-txt-generator' ); ?>">
				<span class="dashicons dashicons-update"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Refresh', 'aiready-llms-txt-generator' ); ?></span>
			</button>
		</div>
	</div>

	<div class="lvc-body">
		<div class="lvc-dial">
			<svg viewBox="0 0 200 120" width="200" height="120" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Visibility score %d of 100', 'aiready-llms-txt-generator' ), $total ) ); ?>">
				<defs>
					<linearGradient id="lvc-grad-<?php echo esc_attr( $tier ); ?>" x1="0%" y1="0%" x2="100%" y2="0%">
						<stop offset="0%" stop-color="<?php echo esc_attr( $color ); ?>" stop-opacity="0.6"/>
						<stop offset="100%" stop-color="<?php echo esc_attr( $color ); ?>"/>
					</linearGradient>
				</defs>
				<!-- Background arc -->
				<path d="M 30 100 A 70 70 0 0 1 170 100" fill="none" stroke="#e2e4e8" stroke-width="14" stroke-linecap="round"/>
				<!-- Progress arc -->
				<path d="M 30 100 A 70 70 0 0 1 170 100"
					fill="none"
					stroke="url(#lvc-grad-<?php echo esc_attr( $tier ); ?>)"
					stroke-width="14"
					stroke-linecap="round"
					stroke-dasharray="<?php echo esc_attr( $dasharray ); ?>"
					style="transition: stroke-dasharray 1s ease"/>
			</svg>
			<div class="lvc-dial-num"><?php echo esc_html( $total ); ?><span>/100</span></div>
		</div>

		<ul class="lvc-subs">
			<?php foreach ( $sub_meta as $key => $meta ) :
				$sub      = $subs[ $key ] ?? [];
				$score_v  = $sub['score'] ?? null;
				$is_pro   = $key === 'contentQuality' && $score_v === null;
				$bar_w    = $score_v === null ? 0 : (int) $score_v;
				$bar_col  = $score_v === null ? '#cbd2db' : self_color( (int) $score_v );
				?>
				<li class="lvc-sub<?php echo $is_pro ? ' lvc-sub-pro' : ''; ?>" data-key="<?php echo esc_attr( $key ); ?>">
					<span class="lvc-sub-label"><?php echo esc_html( $meta['label'] ); ?> <em><?php echo esc_html( $meta['weight'] ); ?></em></span>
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
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php if ( ! empty( $recs ) ) : ?>
		<div class="lvc-recs">
			<h3>💡 <?php esc_html_e( 'Top recommendations', 'aiready-llms-txt-generator' ); ?></h3>
			<ul>
				<?php foreach ( $recs as $rec ) :
					$sev = $rec['severity'] ?? 'low';
					$sevc = $sev_color[ $sev ] ?? '#9aa0b0';
					$action = $rec['action'] ?? [];
					?>
					<li class="lvc-rec lvc-rec-<?php echo esc_attr( $sev ); ?>">
						<span class="lvc-rec-dot" style="background:<?php echo esc_attr( $sevc ); ?>"></span>
						<div class="lvc-rec-text">
							<strong><?php echo esc_html( $rec['title'] ?? '' ); ?></strong>
							<?php if ( ! empty( $rec['description'] ) ) : ?>
								<span class="lvc-rec-desc"><?php echo esc_html( $rec['description'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $action['type'] ) ) :
							$btn_text = $action['text'] ?? __( 'Fix', 'aiready-llms-txt-generator' );
							if ( $action['type'] === 'link' ) : ?>
								<a class="button button-secondary" href="<?php echo esc_url( $action['href'] ?? '#' ); ?>" target="_blank" rel="noopener">
									<?php echo esc_html( $btn_text ); ?> →
								</a>
							<?php elseif ( $action['type'] === 'plugin-action' ) : ?>
								<button type="button" class="button button-primary lvc-action" data-method="<?php echo esc_attr( $action['method'] ?? '' ); ?>">
									<?php echo esc_html( $btn_text ); ?>
								</button>
							<?php elseif ( $action['type'] === 'show-snippet' ) : ?>
								<button type="button" class="button button-secondary lvc-snippet"
										data-snippet="<?php echo esc_attr( $action['snippet'] ?? '' ); ?>">
									<?php echo esc_html( $btn_text ); ?>
								</button>
							<?php endif;
						endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="lvc-foot">
		<small>
			<?php
			printf(
				/* translators: 1: relative time, 2: 'Pro API' or 'local' */
				esc_html__( 'Computed %1$s · source: %2$s', 'aiready-llms-txt-generator' ),
				esc_html( human_time_diff( $computed_at ) . ' ' . __( 'ago', 'aiready-llms-txt-generator' ) ),
				$source === 'api'
					? '<strong>' . esc_html__( 'Pro API', 'aiready-llms-txt-generator' ) . '</strong>'
					: esc_html__( 'local', 'aiready-llms-txt-generator' )
			);
			?>
			· <a href="https://llmstxtgenerator.de/wissen/ai-visibility-score/" target="_blank" rel="noopener">
				<?php esc_html_e( 'How is this score calculated?', 'aiready-llms-txt-generator' ); ?>
			</a>
		</small>
	</div>
</div>

<?php
// Helper: pick bar color by score (function defined inline because templates can be loaded multiple times).
if ( ! function_exists( 'self_color' ) ) {
	function self_color( int $score ): string {
		if ( $score >= 90 ) return '#34d399';
		if ( $score >= 70 ) return '#f59e0b';
		if ( $score >= 40 ) return '#fb923c';
		return '#f87171';
	}
}
