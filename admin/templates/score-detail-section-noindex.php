<?php
/**
 * AI Visibility Score Detail — noindex Compliance section
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $sub      — sub-score data (score, badEntries, wpNoindexTotal, wpNoindexInLlms)
 *   $rows     — detail rows (id, name, permalink, edit_link, source, in_llms_txt)
 *   $weight   — weight string (e.g. "15%")
 *   $focus    — focus key from URL
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$score    = (int) ( $sub['score'] ?? 100 );
$rows     = is_array( $rows ) ? $rows : [];
$total_n  = (int) ( $sub['wpNoindexTotal']  ?? 0 );
$in_llms  = (int) ( $sub['wpNoindexInLlms'] ?? 0 );
$is_focus = ( $focus === 'noindexCompliance' );
$tier_col = LLMSTXT_Visibility_Score::tier_color( $score );

// Filter: only rows where in_llms_txt = true (real conflicts) — but show all for transparency
$conflict_rows = array_filter( $rows, fn( $r ) => ! empty( $r['in_llms_txt'] ) );
$ok_rows       = array_filter( $rows, fn( $r ) => empty( $r['in_llms_txt'] ) );
?>

<section id="sub-noindexCompliance" class="lvc-detail-section <?php echo $is_focus ? 'lvc-detail-section--focus' : ''; ?>">
	<header class="lvc-detail-head">
		<h2><?php esc_html_e( 'noindex Compliance', 'aiready-llms-txt-generator' ); ?></h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-score" style="color:<?php echo esc_attr( $tier_col ); ?>">
				<?php echo esc_html( $score ); ?><span>/100</span>
			</span>
			<span class="lvc-detail-weight"><?php echo esc_html( $weight ); ?></span>
		</div>
	</header>

	<p class="lvc-detail-summary">
		<?php
		if ( empty( $rows ) ) {
			esc_html_e( 'No noindex pages detected. Nothing to clean up.', 'aiready-llms-txt-generator' );
		} else {
			/* translators: 1: total noindex pages, 2: pages still in llms.txt */
			printf(
				/* translators: %1$d: total noindex pages found, %2$d: noindex pages still in llms.txt */
				esc_html__( 'Found %1$d page(s) flagged noindex by an SEO plugin or by WooCommerce. %2$d of those still appear in your llms.txt.', 'aiready-llms-txt-generator' ),
				count( $rows ),
				count( $conflict_rows )
			);
		}
		?>
	</p>

	<?php if ( ! empty( $rows ) ) : ?>
		<table class="lvc-detail-table widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Page', 'aiready-llms-txt-generator' ); ?></th>
					<th><?php esc_html_e( 'noindex Source', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'In llms.txt?', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-action"><?php esc_html_e( 'Action', 'aiready-llms-txt-generator' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				// Show conflicts first, then OKs (so user sees the problems immediately)
				foreach ( array_merge( $conflict_rows, $ok_rows ) as $row ) :
					$conflict = ! empty( $row['in_llms_txt'] );
				?>
					<tr class="<?php echo $conflict ? 'lvc-row-warn' : 'lvc-row-ok'; ?>">
						<td class="lvc-col-name">
							<a href="<?php echo esc_url( $row['permalink'] ?? '#' ); ?>" target="_blank" rel="noopener">
								<?php echo esc_html( $row['name'] ?? '—' ); ?>
							</a>
						</td>
						<td>
							<span class="lvc-source-badge"><?php echo esc_html( $row['source'] ?? '—' ); ?></span>
						</td>
						<td class="lvc-col-check">
							<?php if ( $conflict ) : ?>
								<span class="lvc-check lvc-check-bad">⚠ <?php esc_html_e( 'Yes', 'aiready-llms-txt-generator' ); ?></span>
							<?php else : ?>
								<span class="lvc-check lvc-check-ok">✓ <?php esc_html_e( 'No', 'aiready-llms-txt-generator' ); ?></span>
							<?php endif; ?>
						</td>
						<td class="lvc-col-action">
							<?php if ( $conflict && ! empty( $row['edit_link'] ) ) : ?>
								<a href="<?php echo esc_url( $row['edit_link'] ); ?>" class="button button-small">
									<?php esc_html_e( 'Edit →', 'aiready-llms-txt-generator' ); ?>
								</a>
							<?php else : ?>
								<span class="lvc-no-action">—</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>

	<?php if ( count( $conflict_rows ) > 0 ) : ?>
		<div class="lvc-detail-rec">
			<span class="lvc-detail-rec-icon">💡</span>
			<span class="lvc-detail-rec-text">
				<?php esc_html_e( 'Re-generate now removes any newly noindexed pages from llms.txt.', 'aiready-llms-txt-generator' ); ?>
			</span>
			<button type="button" class="button button-primary lvc-action" data-method="generate">
				<?php esc_html_e( 'Re-generate now', 'aiready-llms-txt-generator' ); ?>
			</button>
		</div>
	<?php endif; ?>
</section>
