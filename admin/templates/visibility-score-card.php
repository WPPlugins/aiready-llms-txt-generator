<?php
/**
 * Visibility Score card template — collapsible compact view.
 *
 * Compact (default): Score + tier + last update + expand button — single row.
 * Expanded (on click): sub-scores + recommendations + footer link.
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
	'excellent'       => __( 'Excellent', 'aiready-llms-txt-generator' ),
	'good'            => __( 'Good', 'aiready-llms-txt-generator' ),
	'needs-attention' => __( 'Needs attention', 'aiready-llms-txt-generator' ),
	'critical'        => __( 'Critical', 'aiready-llms-txt-generator' ),
][ $tier ] ?? '';

$sub_meta = [
	'schemaOrg'         => [ 'label' => __( 'Schema.org Coverage', 'aiready-llms-txt-generator' ),  'weight' => '30%' ],
	'llmsTxtHealth'     => [ 'label' => __( 'llms.txt Health', 'aiready-llms-txt-generator' ),     'weight' => '25%' ],
	'crawlerAccess'     => [ 'label' => __( 'AI Crawler Access', 'aiready-llms-txt-generator' ),   'weight' => '15%' ],
	'contentQuality'    => [ 'label' => __( 'Content Quality', 'aiready-llms-txt-generator' ),     'weight' => '15%' ],
	'noindexCompliance' => [ 'label' => __( 'noindex Compliance', 'aiready-llms-txt-generator' ), 'weight' => '15%' ],
];

$sev_color = [ 'high' => '#f87171', 'medium' => '#f59e0b', 'low' => '#60a5fa' ];

$rec_count   = count( $recs );
$age_minutes = max( 1, (int) round( ( time() - $computed_at ) / 60 ) );
?>

<div class="llmstxt-vscore" data-source="<?php echo esc_attr( $source ); ?>" data-expanded="0">

	<!-- Compact bar: always visible -->
	<div class="lvc-compact">
		<div class="lvc-compact-num" style="color:<?php echo esc_attr( $color ); ?>">
			<?php echo esc_html( $total ); ?><span>/100</span>
		</div>
		<div class="lvc-compact-info">
			<strong><?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?></strong>
			<span class="lvc-tier lvc-tier-<?php echo esc_attr( $tier ); ?>"><?php echo esc_html( $tier_label ); ?></span>
			<?php if ( $rec_count > 0 ) : ?>
				<span class="lvc-rec-count">
					<?php
					printf(
						/* translators: %d = number of recommendations */
						esc_html( _n( '%d recommendation', '%d recommendations', $rec_count, 'aiready-llms-txt-generator' ) ),
						(int) $rec_count
					);
					?>
				</span>
			<?php endif; ?>
		</div>
		<div class="lvc-compact-actions">
			<button type="button" class="button button-link lvc-refresh" id="lvc-refresh-btn" title="<?php esc_attr_e( 'Refresh score', 'aiready-llms-txt-generator' ); ?>">
				<span class="dashicons dashicons-update"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Refresh', 'aiready-llms-txt-generator' ); ?></span>
			</button>
			<button type="button" class="button lvc-toggle" aria-expanded="false">
				<span class="lvc-toggle-show"><?php esc_html_e( 'Show details', 'aiready-llms-txt-generator' ); ?></span>
				<span class="lvc-toggle-hide"><?php esc_html_e( 'Hide details', 'aiready-llms-txt-generator' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Detail block: hidden by default, shown when expanded -->
	<div class="lvc-detail">
		<ul class="lvc-subs">
			<?php foreach ( $sub_meta as $key => $meta ) :
				$sub      = $subs[ $key ] ?? [];
				$score_v  = $sub['score'] ?? null;
				$is_pro   = $key === 'contentQuality' && $score_v === null;
				$bar_w    = $score_v === null ? 0 : (int) $score_v;
				$bar_col  = $score_v === null ? '#cbd2db' : LLMSTXT_Visibility_Score::tier_color( (int) $score_v );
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
			<small>
				<?php
				/* translators: %d = minutes since last update */
				printf( esc_html( _n( 'Updated %d minute ago', 'Updated %d minutes ago', $age_minutes, 'aiready-llms-txt-generator' ) ), (int) $age_minutes );
				?>
				· <?php echo $source === 'api' ? esc_html__( 'Pro API', 'aiready-llms-txt-generator' ) : esc_html__( 'local check', 'aiready-llms-txt-generator' ); ?>
				· <a href="https://llmstxtgenerator.de/wissen/ai-visibility-score/" target="_blank" rel="noopener"><?php esc_html_e( 'How is this calculated?', 'aiready-llms-txt-generator' ); ?></a>
			</small>
		</div>
	</div>
</div>