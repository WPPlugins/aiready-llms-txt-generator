<?php
/**
 * Visibility Score — small sidebar widget.
 *
 * Renders as one of the sidebar cards (like "Your llms.txt URLs", "Documentation").
 * Shows: score number, tier pill, top recommendation, link to full report.
 * No big dial, no sub-score bars — those are in the (future) full report page.
 *
 * @package aiready-llms-txt-generator
 * @since   1.4.5
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$total       = (int) ( $score['total'] ?? 0 );
$tier        = $score['tier']  ?? 'critical';
$color       = $score['color'] ?? '#f87171';
$recs        = $score['recommendations'] ?? [];
$source      = $score['source'] ?? 'local';
$computed_at = (int) ( $score['computed_at'] ?? time() );

$tier_label = [
	'excellent'       => __( 'Excellent', 'aiready-llms-txt-generator' ),
	'good'            => __( 'Good', 'aiready-llms-txt-generator' ),
	'needs-attention' => __( 'Needs attention', 'aiready-llms-txt-generator' ),
	'critical'        => __( 'Critical', 'aiready-llms-txt-generator' ),
][ $tier ] ?? '';

$age_minutes = max( 1, (int) round( ( time() - $computed_at ) / 60 ) );
$top_rec     = $recs[0] ?? null;
?>

<div class="llmstxt-card llmstxt-vscore-sidebar" data-source="<?php echo esc_attr( $source ); ?>">
	<h3>
		<?php esc_html_e( 'AI Visibility Score', 'aiready-llms-txt-generator' ); ?>
		<button type="button" class="lvc-refresh" id="lvc-refresh-btn" title="<?php esc_attr_e( 'Refresh score', 'aiready-llms-txt-generator' ); ?>">
			<span class="dashicons dashicons-update"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Refresh', 'aiready-llms-txt-generator' ); ?></span>
		</button>
	</h3>

	<div class="lvc-score-line">
		<span class="lvc-score-num" style="color:<?php echo esc_attr( $color ); ?>"><?php echo esc_html( $total ); ?></span>
		<span class="lvc-score-max">/ 100</span>
		<span class="lvc-tier lvc-tier-<?php echo esc_attr( $tier ); ?>"><?php echo esc_html( $tier_label ); ?></span>
	</div>

	<?php if ( $top_rec ) :
		$sev = $top_rec['severity'] ?? 'low';
		$action = $top_rec['action'] ?? [];
		?>
		<div class="lvc-top-rec lvc-rec-<?php echo esc_attr( $sev ); ?>">
			<p class="lvc-top-rec-title">💡 <?php echo esc_html( $top_rec['title'] ?? '' ); ?></p>
			<?php if ( ! empty( $action['type'] ) ) :
				$btn_text = $action['text'] ?? __( 'Fix', 'aiready-llms-txt-generator' );
				if ( $action['type'] === 'link' ) : ?>
					<a class="button button-secondary button-small" href="<?php echo esc_url( $action['href'] ?? '#' ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $btn_text ); ?> →</a>
				<?php elseif ( $action['type'] === 'plugin-action' ) : ?>
					<button type="button" class="button button-primary button-small lvc-action" data-method="<?php echo esc_attr( $action['method'] ?? '' ); ?>"><?php echo esc_html( $btn_text ); ?></button>
				<?php elseif ( $action['type'] === 'show-snippet' ) : ?>
					<button type="button" class="button button-secondary button-small lvc-snippet" data-snippet="<?php echo esc_attr( $action['snippet'] ?? '' ); ?>"><?php echo esc_html( $btn_text ); ?></button>
				<?php endif;
			endif; ?>
		</div>
	<?php endif; ?>

	<p class="lvc-foot">
		<?php
		/* translators: %d = minutes since last update */
		printf( esc_html( _n( 'Updated %d minute ago', 'Updated %d minutes ago', $age_minutes, 'aiready-llms-txt-generator' ) ), (int) $age_minutes );
		?>
		· <a href="https://llmstxtgenerator.de/wissen/ai-visibility-score/" target="_blank" rel="noopener"><?php esc_html_e( 'Learn more', 'aiready-llms-txt-generator' ); ?></a>
	</p>
</div>