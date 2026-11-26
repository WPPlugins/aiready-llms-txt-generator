<?php
/**
 * AI Visibility Score Detail — AI Crawler Access section
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $sub      — sub-score data (score, bots, allowedCount, totalBots)
 *   $detail   — detail data (bots, allowedCount, totalBots, hasLlmsAllow, blocked, snippet)
 *   $weight   — weight string (e.g. "15%")
 *   $focus    — focus key from URL
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$score      = (int) ( $sub['score'] ?? 0 );
$bots       = $detail['bots']         ?? [];
$allowed    = (int) ( $detail['allowedCount'] ?? 0 );
$total_b    = (int) ( $detail['totalBots']    ?? 6 );
$has_allow  = ! empty( $detail['hasLlmsAllow'] );
$blocked    = (array) ( $detail['blocked'] ?? [] );
$snippet    = (string) ( $detail['snippet'] ?? '' );
$is_focus   = ( $focus === 'crawlerAccess' );
$tier_col   = LLMSTXT_Visibility_Score::tier_color( $score );
?>

<section id="sub-crawlerAccess" class="lvc-detail-section <?php echo $is_focus ? 'lvc-detail-section--focus' : ''; ?>">
	<header class="lvc-detail-head">
		<h2><?php esc_html_e( 'AI Crawler Access', 'aiready-llms-txt-generator' ); ?></h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-score" style="color:<?php echo esc_attr( $tier_col ); ?>">
				<?php echo esc_html( $score ); ?><span>/100</span>
			</span>
			<span class="lvc-detail-weight"><?php echo esc_html( $weight ); ?></span>
		</div>
	</header>

	<p class="lvc-detail-summary">
		<?php
		/* translators: 1: allowed bots, 2: total bots */
		printf(
			/* translators: %1$d: AI crawlers allowed in robots.txt, %2$d: total known AI crawlers */
			esc_html__( '%1$d of %2$d known AI crawlers are allowed in your robots.txt.', 'aiready-llms-txt-generator' ),
			(int) $allowed,
			(int) $total_b
		);
		if ( $has_allow ) {
			echo ' ';
			esc_html_e( 'Bonus: explicit Allow: /llms.txt detected (+10).', 'aiready-llms-txt-generator' );
		}
		?>
	</p>

	<table class="lvc-detail-table lvc-crawler-table widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Crawler', 'aiready-llms-txt-generator' ); ?></th>
				<th class="lvc-col-check"><?php esc_html_e( 'Status', 'aiready-llms-txt-generator' ); ?></th>
				<th><?php esc_html_e( 'Notes', 'aiready-llms-txt-generator' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $bots as $bot => $is_allowed ) : ?>
				<tr class="<?php echo $is_allowed ? 'lvc-row-ok' : 'lvc-row-warn'; ?>">
					<td class="lvc-col-name"><code><?php echo esc_html( $bot ); ?></code></td>
					<td class="lvc-col-check">
						<?php if ( $is_allowed ) : ?>
							<span class="lvc-check lvc-check-ok">✓ <?php esc_html_e( 'Allowed', 'aiready-llms-txt-generator' ); ?></span>
						<?php else : ?>
							<span class="lvc-check lvc-check-bad">✗ <?php esc_html_e( 'Blocked', 'aiready-llms-txt-generator' ); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<?php if ( $is_allowed ) : ?>
							<span class="lvc-no-action"><?php esc_html_e( 'No Disallow rule for this bot.', 'aiready-llms-txt-generator' ); ?></span>
						<?php else : ?>
							<?php esc_html_e( 'robots.txt has Disallow: / for this User-agent.', 'aiready-llms-txt-generator' ); ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php // v1.9.0: user-triggered fetchers — shown for information, not part of the score
			foreach ( (array) ( $detail['infoBots'] ?? [] ) as $bot => $is_allowed ) : ?>
				<tr>
					<td class="lvc-col-name"><code><?php echo esc_html( $bot ); ?></code></td>
					<td class="lvc-col-check"><span class="lvc-no-action"><?php echo $is_allowed ? esc_html__( 'Not blocked', 'aiready-llms-txt-generator' ) : esc_html__( 'Disallow rule found', 'aiready-llms-txt-generator' ); ?></span></td>
					<td><?php esc_html_e( 'Fetches a page when a user asks for it. Not scored: according to the provider, robots.txt rules may not apply to this agent.', 'aiready-llms-txt-generator' ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( ! empty( $snippet ) ) : ?>
		<div class="lvc-snippet-block">
			<div class="lvc-snippet-head">
				<strong><?php esc_html_e( 'Add this to your robots.txt to fix the issues above:', 'aiready-llms-txt-generator' ); ?></strong>
				<button type="button" class="button button-secondary lvc-snippet-copy" data-snippet="<?php echo esc_attr( $snippet ); ?>">
					<span class="dashicons dashicons-clipboard"></span>
					<?php esc_html_e( 'Copy snippet', 'aiready-llms-txt-generator' ); ?>
				</button>
			</div>
			<pre class="lvc-snippet-pre"><?php echo esc_html( $snippet ); ?></pre>
		</div>
	<?php endif; ?>
</section>
