<?php
/**
 * AI Visibility Score Detail — llms.txt Health section
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $sub      — sub-score data (score, checks{exists, hasTitle, hasSections, hasEnoughPages, fresh, hasFullVersion, ageDays, pageCount})
 *   $checks   — detail data (same 6 booleans + raw values)
 *   $weight   — weight string (e.g. "25%")
 *   $focus    — focus key from URL
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$score    = (int) ( $sub['score'] ?? 0 );
$checks   = is_array( $checks ) ? $checks : [];
$is_focus = ( $focus === 'llmsTxtHealth' );
$tier_col = LLMSTXT_Visibility_Score::tier_color( $score );

$check_meta = [
	'exists' => [
		'label' => __( 'File exists', 'aiready-llms-txt-generator' ),
		'tip'   => __( '/llms.txt is reachable on the site root.', 'aiready-llms-txt-generator' ),
	],
	'hasTitle' => [
		'label' => __( 'Has title', 'aiready-llms-txt-generator' ),
		'tip'   => __( 'The file starts with a level-1 heading (#).', 'aiready-llms-txt-generator' ),
	],
	'hasSections' => [
		'label' => __( 'Has sections', 'aiready-llms-txt-generator' ),
		'tip'   => __( 'Contains structured ## sections (Pages, Documentation, Products).', 'aiready-llms-txt-generator' ),
	],
	'hasEnoughPages' => [
		'label' => __( 'Has enough entries', 'aiready-llms-txt-generator' ),
		'tip'   => __( 'At least 5 link entries are listed.', 'aiready-llms-txt-generator' ),
	],
	'fresh' => [
		'label' => __( 'Fresh', 'aiready-llms-txt-generator' ),
		'tip'   => __( 'Last-Modified header indicates the file is younger than 7 days.', 'aiready-llms-txt-generator' ),
	],
	'hasFullVersion' => [
		'label' => __( 'Has llms-full.txt', 'aiready-llms-txt-generator' ),
		'tip'   => __( 'Extended version /llms-full.txt is also present.', 'aiready-llms-txt-generator' ),
	],
];

$exists = ! empty( $checks['exists'] );
?>

<section id="sub-llmsTxtHealth" class="lvc-detail-section <?php echo $is_focus ? 'lvc-detail-section--focus' : ''; ?>">
	<header class="lvc-detail-head">
		<h2><?php esc_html_e( 'llms.txt Health', 'aiready-llms-txt-generator' ); ?></h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-score" style="color:<?php echo esc_attr( $tier_col ); ?>">
				<?php echo esc_html( $score ); ?><span>/100</span>
			</span>
			<span class="lvc-detail-weight"><?php echo esc_html( $weight ); ?></span>
		</div>
	</header>

	<p class="lvc-detail-summary">
		<?php if ( ! $exists ) : ?>
			<?php esc_html_e( 'No /llms.txt found on the site root. Generate one to start ranking with AI assistants.', 'aiready-llms-txt-generator' ); ?>
		<?php else :
			$page_count = (int) ( $checks['pageCount'] ?? 0 );
			$age_days   = $checks['ageDays'] ?? null;
			/* translators: 1: link entries, 2: age in days */
			printf(
				/* translators: %1$d: number of link entries in llms.txt */
				esc_html__( '/llms.txt is live with %1$d link entries.', 'aiready-llms-txt-generator' ),
				(int) $page_count
			);
			if ( $age_days !== null ) {
				echo ' ';
				printf(
					/* translators: %d = days */
					esc_html( _n( 'Last updated %d day ago.', 'Last updated %d days ago.', (int) $age_days, 'aiready-llms-txt-generator' ) ),
					(int) $age_days
				);
			}
		endif; ?>
	</p>

	<div class="lvc-check-grid">
		<?php foreach ( $check_meta as $key => $meta ) :
			$pass = ! empty( $checks[ $key ] );
		?>
			<div class="lvc-check-cell <?php echo $pass ? 'lvc-check-cell-ok' : 'lvc-check-cell-bad'; ?>" title="<?php echo esc_attr( $meta['tip'] ); ?>">
				<span class="lvc-check-icon"><?php echo $pass ? '✓' : '✗'; ?></span>
				<span class="lvc-check-label"><?php echo esc_html( $meta['label'] ); ?></span>
				<?php if ( $key === 'fresh' && isset( $checks['ageDays'] ) ) : ?>
					<span class="lvc-check-detail"><?php
						/* translators: %d = days */
						printf( esc_html( _n( '%d day', '%d days', (int) $checks['ageDays'], 'aiready-llms-txt-generator' ) ), (int) $checks['ageDays'] );
					?></span>
				<?php elseif ( $key === 'hasEnoughPages' && isset( $checks['pageCount'] ) ) : ?>
					<span class="lvc-check-detail"><?php
						/* translators: %d = entries */
						printf( esc_html( _n( '%d entry', '%d entries', (int) $checks['pageCount'], 'aiready-llms-txt-generator' ) ), (int) $checks['pageCount'] );
					?></span>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $score < 100 ) : ?>
		<div class="lvc-detail-rec">
			<span class="lvc-detail-rec-icon">💡</span>
			<span class="lvc-detail-rec-text">
				<?php
				if ( ! $exists ) {
					esc_html_e( 'Generate your llms.txt now to get AI-discoverable.', 'aiready-llms-txt-generator' );
				} else {
					esc_html_e( 'Re-generate to refresh the file with your latest content.', 'aiready-llms-txt-generator' );
				}
				?>
			</span>
			<button type="button" class="button button-primary lvc-action" data-method="generate">
				<?php echo $exists
					? esc_html__( 'Re-generate now', 'aiready-llms-txt-generator' )
					: esc_html__( 'Generate now', 'aiready-llms-txt-generator' ); ?>
			</button>
		</div>
	<?php endif; ?>
</section>
