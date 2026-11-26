<?php
/**
 * AI Visibility Score Detail — Content Quality section (Pro-only)
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $sub        — sub-score data (score may be null in Free)
 *   $detail     — detail data (pages array) or null when Free / API unavailable
 *   $is_pro     — bool: whether the user has a verified Pro key
 *   $weight     — weight string (e.g. "15%")
 *   $focus      — focus key from URL
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$score      = $sub['score'] ?? null;
$is_focus   = ( $focus === 'contentQuality' );
$tier_col   = $score === null ? '#cbd2db' : LLMSTXT_Visibility_Score::tier_color( (int) $score );
?>

<section id="sub-contentQuality" class="lvc-detail-section <?php echo $is_focus ? 'lvc-detail-section--focus' : ''; ?> <?php echo $is_pro ? '' : 'lvc-detail-section--locked'; ?>">
	<header class="lvc-detail-head">
		<h2>
			<?php esc_html_e( 'Content Quality', 'aiready-llms-txt-generator' ); ?>
			<span class="lvc-pro-badge"><?php esc_html_e( 'Pro', 'aiready-llms-txt-generator' ); ?></span>
		</h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-score" style="color:<?php echo esc_attr( $tier_col ); ?>">
				<?php
				if ( $score === null ) {
					echo '—<span>/100</span>';
				} else {
					echo esc_html( (int) $score ) . '<span>/100</span>';
				}
				?>
			</span>
			<span class="lvc-detail-weight"><?php echo esc_html( $weight ); ?></span>
		</div>
	</header>

	<?php if ( ! $is_pro ) : ?>
		<div class="lvc-locked-overlay">
			<div class="lvc-locked-content">
				<span class="lvc-locked-icon">🔒</span>
				<h3><?php esc_html_e( 'Upgrade to Pro to see Content Quality details', 'aiready-llms-txt-generator' ); ?></h3>
				<p>
					<?php esc_html_e( 'Pro mode crawls 10–50 sample pages and scores titles, meta descriptions, H1 tags, alt-tag coverage and Open Graph tags per page.', 'aiready-llms-txt-generator' ); ?>
				</p>
				<a href="<?php echo esc_url( llmstxt_site_url( 'pro' ) ); ?>" target="_blank" rel="noopener" class="button button-primary">
					<?php esc_html_e( 'See Pro plans →', 'aiready-llms-txt-generator' ); ?>
				</a>
			</div>
		</div>
	<?php elseif ( ! is_array( $detail ) || empty( $detail['pages'] ) ) : ?>
		<p class="lvc-detail-summary lvc-detail-warn">
			<?php esc_html_e( 'Content Quality details are temporarily unavailable. The Pro API did not return per-page data on the last crawl. Use the Re-Crawl button at the top of the page to try again.', 'aiready-llms-txt-generator' ); ?>
		</p>
	<?php else :
		$pages       = (array) $detail['pages'];
		$sample_size = (int) ( $detail['sample_size'] ?? count( $pages ) );
		$pages_ok    = (int) ( $detail['pages_ok']    ?? count( $pages ) );
	?>
		<p class="lvc-detail-summary">
			<?php
			/* translators: 1: pages successfully crawled, 2: total sample size */
			printf(
				/* translators: %1$d: successfully crawled pages, %2$d: total sample size */
				esc_html__( 'Crawled %1$d of %2$d sample pages.', 'aiready-llms-txt-generator' ),
				(int) $pages_ok,
				(int) $sample_size
			);
			?>
		</p>

		<table class="lvc-detail-table widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Page', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'Title', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'Meta', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'H1', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'Alt-Tags', 'aiready-llms-txt-generator' ); ?></th>
					<th class="lvc-col-check"><?php esc_html_e( 'OG-Tags', 'aiready-llms-txt-generator' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $pages as $p ) :
					if ( empty( $p['fetched'] ) ) {
						$row_class = 'lvc-row-warn';
					} else {
						$ok_count =
							( ( ! empty( $p['title_length'] ) && $p['title_length'] >= 30 && $p['title_length'] <= 60 ) ? 1 : 0 ) +
							( ( ! empty( $p['meta_length'] )  && $p['meta_length']  >= 120 && $p['meta_length']  <= 160 ) ? 1 : 0 ) +
							( ! empty( $p['has_h1'] ) ? 1 : 0 ) +
							( ( isset( $p['alt_tags_ratio'] ) && (float) $p['alt_tags_ratio'] >= 0.8 ) ? 1 : 0 ) +
							( ! empty( $p['has_og_tags'] ) ? 1 : 0 );
						$row_class = $ok_count >= 4 ? 'lvc-row-ok' : 'lvc-row-warn';
					}

					// Title status
					$title_len = $p['title_length'] ?? null;
					if ( $title_len === null ) {
						$title_html = '<span class="lvc-check lvc-check-bad">✗</span>';
					} elseif ( $title_len >= 30 && $title_len <= 60 ) {
						$title_html = '<span class="lvc-check lvc-check-ok">✓</span><span class="lvc-check-detail">' . (int) $title_len . '</span>';
					} elseif ( $title_len < 30 ) {
						$title_html = '<span class="lvc-check lvc-check-warn" title="' . esc_attr__( 'Title is too short (below 30 chars)', 'aiready-llms-txt-generator' ) . '">' . esc_html__( 'short', 'aiready-llms-txt-generator' ) . '</span>';
					} else {
						$title_html = '<span class="lvc-check lvc-check-warn" title="' . esc_attr__( 'Title is too long (above 60 chars)', 'aiready-llms-txt-generator' ) . '">' . esc_html__( 'long', 'aiready-llms-txt-generator' ) . '</span>';
					}

					// Meta status
					$meta_len = $p['meta_length'] ?? null;
					if ( $meta_len === null ) {
						$meta_html = '<span class="lvc-check lvc-check-bad">✗</span>';
					} elseif ( $meta_len >= 120 && $meta_len <= 160 ) {
						$meta_html = '<span class="lvc-check lvc-check-ok">✓</span><span class="lvc-check-detail">' . (int) $meta_len . '</span>';
					} elseif ( $meta_len < 120 ) {
						$meta_html = '<span class="lvc-check lvc-check-warn" title="' . esc_attr__( 'Meta description is too short (below 120 chars)', 'aiready-llms-txt-generator' ) . '">' . esc_html__( 'short', 'aiready-llms-txt-generator' ) . '</span>';
					} else {
						$meta_html = '<span class="lvc-check lvc-check-warn" title="' . esc_attr__( 'Meta description is too long (above 160 chars)', 'aiready-llms-txt-generator' ) . '">' . esc_html__( 'long', 'aiready-llms-txt-generator' ) . '</span>';
					}

					// Alt ratio
					$alt_ratio = isset( $p['alt_tags_ratio'] ) ? (float) $p['alt_tags_ratio'] : null;
					$imgs      = (int) ( $p['images_total'] ?? 0 );
					$alt_imgs  = (int) ( $p['images_with_alt'] ?? 0 );
					if ( $imgs === 0 ) {
						$alt_html = '<span class="lvc-check lvc-check-ok" title="' . esc_attr__( 'No images on this page', 'aiready-llms-txt-generator' ) . '">—</span>';
					} elseif ( $alt_ratio >= 0.8 ) {
						$alt_html = '<span class="lvc-check lvc-check-ok">✓</span><span class="lvc-check-detail">' . $alt_imgs . '/' . $imgs . '</span>';
					} else {
						$alt_html = '<span class="lvc-check lvc-check-bad">✗</span><span class="lvc-check-detail">' . $alt_imgs . '/' . $imgs . '</span>';
					}
				?>
					<tr class="<?php echo esc_attr( $row_class ); ?>">
						<td class="lvc-col-name">
							<a href="<?php echo esc_url( $p['url'] ?? '#' ); ?>" target="_blank" rel="noopener">
								<?php
								$path = wp_parse_url( $p['url'] ?? '', PHP_URL_PATH ) ?: '/';
								echo esc_html( $path );
								?>
							</a>
						</td>
						<td class="lvc-col-check"><?php echo wp_kses_post( $title_html ); ?></td>
						<td class="lvc-col-check"><?php echo wp_kses_post( $meta_html ); ?></td>
						<td class="lvc-col-check">
							<span class="lvc-check <?php echo ! empty( $p['has_h1'] ) ? 'lvc-check-ok' : 'lvc-check-bad'; ?>">
								<?php echo ! empty( $p['has_h1'] ) ? '✓' : '✗'; ?>
							</span>
							<?php if ( isset( $p['h1_count'] ) && (int) $p['h1_count'] !== 1 ) : ?>
								<span class="lvc-check-detail" title="<?php esc_attr_e( 'Number of H1 tags found', 'aiready-llms-txt-generator' ); ?>"><?php echo (int) $p['h1_count']; ?></span>
							<?php endif; ?>
						</td>
						<td class="lvc-col-check"><?php echo wp_kses_post( $alt_html ); ?></td>
						<td class="lvc-col-check">
							<span class="lvc-check <?php echo ! empty( $p['has_og_tags'] ) ? 'lvc-check-ok' : 'lvc-check-bad'; ?>">
								<?php echo ! empty( $p['has_og_tags'] ) ? '✓' : '✗'; ?>
							</span>
							<?php if ( isset( $p['og_count'] ) ) : ?>
								<span class="lvc-check-detail"><?php echo (int) $p['og_count']; ?>/3</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</section>
