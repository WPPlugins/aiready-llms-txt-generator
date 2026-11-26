<?php
/**
 * AI Visibility Score Detail — Schema.org Coverage section
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $sub      — sub-score data (score, productsTotal, productsWithSchema, note)
 *   $rows     — detail rows (id, name, permalink, edit_link, has_type, has_price, has_offers, is_complete)
 *   $weight   — weight string (e.g. "30%")
 *   $focus    — focus key from URL (?focus=...)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$score    = (int) ( $sub['score'] ?? 0 );
$total_p  = (int) ( $sub['productsTotal'] ?? 0 );
$with_p   = (int) ( $sub['productsWithSchema'] ?? 0 );
$missing  = max( 0, $total_p - $with_p );
$rows     = is_array( $rows ) ? $rows : [];
$is_focus = ( $focus === 'schemaOrg' );
$tier_col = LLMSTXT_Visibility_Score::tier_color( $score );
?>

<section id="sub-schemaOrg" class="lvc-detail-section <?php echo $is_focus ? 'lvc-detail-section--focus' : ''; ?>">
	<header class="lvc-detail-head">
		<h2><?php esc_html_e( 'Schema.org Coverage', 'aiready-llms-txt-generator' ); ?></h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-score" style="color:<?php echo esc_attr( $tier_col ); ?>">
				<?php echo esc_html( $score ); ?><span>/100</span>
			</span>
			<span class="lvc-detail-weight"><?php echo esc_html( $weight ); ?></span>
		</div>
	</header>

	<p class="lvc-detail-summary">
		<?php
		if ( ! class_exists( 'WooCommerce' ) ) {
			esc_html_e( 'WooCommerce is not active. We checked the homepage for any JSON-LD instead.', 'aiready-llms-txt-generator' );
		} elseif ( $total_p === 0 ) {
			esc_html_e( 'No published products found in WooCommerce.', 'aiready-llms-txt-generator' );
		} else {
			/* translators: 1: products with valid schema, 2: products sampled */
			printf(
				/* translators: %1$d: products with valid schema, %2$d: total sampled products */
				esc_html__( '%1$d of %2$d sampled products have valid Product schema with @type and price.', 'aiready-llms-txt-generator' ),
				(int) $with_p,
				(int) $total_p
			);
		}
		?>
	</p>

	<?php if ( ! empty( $rows ) ) : ?>
		<table class="lvc-detail-table widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Product', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><code>@type</code></th>
					<th class="lvc-col-check"><code>price</code></th>
					<th class="lvc-col-check"><code>offers</code></th>
					<th class="lvc-col-action"><?php esc_html_e( 'Action', 'aiready-llms-txt-generator' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) :
					$complete = ! empty( $row['is_complete'] );
				?>
					<tr class="<?php echo $complete ? 'lvc-row-ok' : 'lvc-row-warn'; ?>">
						<td class="lvc-col-name">
							<a href="<?php echo esc_url( $row['permalink'] ?? '#' ); ?>" target="_blank" rel="noopener">
								<?php echo esc_html( $row['name'] ?? '—' ); ?>
							</a>
						</td>
						<td class="lvc-col-check">
							<span class="lvc-check <?php echo ! empty( $row['has_type'] ) ? 'lvc-check-ok' : 'lvc-check-bad'; ?>">
								<?php echo ! empty( $row['has_type'] ) ? '✓' : '✗'; ?>
							</span>
						</td>
						<td class="lvc-col-check">
							<span class="lvc-check <?php echo ! empty( $row['has_price'] ) ? 'lvc-check-ok' : 'lvc-check-bad'; ?>">
								<?php echo ! empty( $row['has_price'] ) ? '✓' : '✗'; ?>
							</span>
						</td>
						<td class="lvc-col-check">
							<span class="lvc-check <?php echo ! empty( $row['has_offers'] ) ? 'lvc-check-ok' : 'lvc-check-bad'; ?>">
								<?php echo ! empty( $row['has_offers'] ) ? '✓' : '✗'; ?>
							</span>
						</td>
						<td class="lvc-col-action">
							<?php if ( ! $complete && ! empty( $row['edit_link'] ) ) : ?>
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

	<?php if ( $missing > 0 ) : ?>
		<div class="lvc-detail-rec">
			<span class="lvc-detail-rec-icon">💡</span>
			<span class="lvc-detail-rec-text">
				<?php
				/* translators: %d = number of products missing schema */
				printf(
					/* translators: %d: number of products missing schema markup */
					esc_html( _n(
						'Add Schema.org Product markup to %d product.',
						'Add Schema.org Product markup to %d products.',
						$missing,
						'aiready-llms-txt-generator'
					) ),
					(int) $missing
				);
				?>
			</span>
			<a href="<?php echo esc_url( llmstxt_site_url( 'schema-guide' ) ); ?>" target="_blank" rel="noopener" class="button button-secondary">
				<?php esc_html_e( 'Read guide →', 'aiready-llms-txt-generator' ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
