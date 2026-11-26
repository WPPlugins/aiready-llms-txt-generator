<?php
/**
 * AI Visibility Score Detail — History Sparkline (Pro-only)
 *
 * @package aiready-llms-txt-generator
 * @since   1.5.0
 *
 * Available variables:
 *   $history  — array of {date, total, tier} entries (last 30 days)
 *   $is_pro   — bool
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$has_data = is_array( $history ) && count( $history ) >= 2;
?>

<section class="lvc-detail-section lvc-detail-section--history <?php echo $is_pro ? '' : 'lvc-detail-section--locked'; ?>">
	<header class="lvc-detail-head">
		<h2>
			<?php esc_html_e( 'Score History', 'aiready-llms-txt-generator' ); ?>
			<span class="lvc-pro-badge"><?php esc_html_e( 'Pro', 'aiready-llms-txt-generator' ); ?></span>
		</h2>
		<div class="lvc-detail-head-meta">
			<span class="lvc-detail-weight">
				<?php /* translators: %d = days */
				printf( esc_html__( 'last %d days', 'aiready-llms-txt-generator' ), 30 ); ?>
			</span>
		</div>
	</header>

	<?php if ( ! $is_pro ) : ?>
		<div class="lvc-locked-overlay">
			<div class="lvc-locked-content">
				<span class="lvc-locked-icon">🔒</span>
				<h3><?php esc_html_e( 'Upgrade to Pro to track score history', 'aiready-llms-txt-generator' ); ?></h3>
				<p>
					<?php esc_html_e( 'Pro displays a 30-day sparkline of your visibility score so you can monitor improvements over time. Snapshots are recorded automatically — no manual action needed.', 'aiready-llms-txt-generator' ); ?>
				</p>
				<a href="<?php echo esc_url( llmstxt_site_url( 'pro' ) ); ?>" target="_blank" rel="noopener" class="button button-primary">
					<?php esc_html_e( 'See Pro plans →', 'aiready-llms-txt-generator' ); ?>
				</a>
			</div>
		</div>
	<?php elseif ( ! $has_data ) : ?>
		<p class="lvc-detail-summary">
			<?php esc_html_e( 'Not enough history yet. Snapshots are recorded automatically every time your score is computed (every 6 hours). Come back tomorrow to see the trend.', 'aiready-llms-txt-generator' ); ?>
		</p>
	<?php else :
		// Compute SVG path
		$width      = 800;
		$height     = 140;
		$pad_left   = 40;
		$pad_right  = 20;
		$pad_top    = 20;
		$pad_bottom = 30;
		$plot_w     = $width  - $pad_left - $pad_right;
		$plot_h     = $height - $pad_top  - $pad_bottom;

		$count   = count( $history );
		$step_x  = $count > 1 ? $plot_w / ( $count - 1 ) : $plot_w;

		$points = [];
		foreach ( $history as $i => $entry ) {
			$total = (int) ( $entry['total'] ?? 0 );
			$x     = $pad_left + ( $i * $step_x );
			$y     = $pad_top + ( ( 100 - $total ) / 100 ) * $plot_h;
			$points[] = [
				'x'     => $x,
				'y'     => $y,
				'total' => $total,
				'date'  => $entry['date'] ?? '',
				'tier'  => $entry['tier'] ?? 'critical',
			];
		}

		$path_d = '';
		foreach ( $points as $i => $p ) {
			$path_d .= ( $i === 0 ? 'M' : 'L' ) . sprintf( '%.1f,%.1f ', $p['x'], $p['y'] );
		}

		// Latest + 7-days-ago comparison
		$latest    = end( $history );
		reset( $history );
		$cutoff_ts = strtotime( '-7 days' );
		$earlier   = null;
		foreach ( $history as $entry ) {
			if ( strtotime( $entry['date'] ?? '' ) >= $cutoff_ts ) {
				if ( $earlier === null ) $earlier = $entry;
			}
		}
		// "earlier" = first snapshot in last 7 days; "latest" = today
		$delta = $earlier && isset( $earlier['total'], $latest['total'] )
			? (int) $latest['total'] - (int) $earlier['total']
			: null;
	?>
		<div class="lvc-sparkline-wrap">
			<svg viewBox="0 0 <?php echo (int) $width; ?> <?php echo (int) $height; ?>" class="lvc-sparkline" role="img" aria-label="<?php esc_attr_e( 'Score history over the last 30 days', 'aiready-llms-txt-generator' ); ?>">
				<!-- Grid lines -->
				<?php foreach ( [ 0, 25, 50, 75, 100 ] as $val ) :
					$y = $pad_top + ( ( 100 - $val ) / 100 ) * $plot_h;
				?>
					<line x1="<?php echo (int) $pad_left; ?>" y1="<?php echo (float) $y; ?>" x2="<?php echo (int) ( $width - $pad_right ); ?>" y2="<?php echo (float) $y; ?>" stroke="#e6e8eb" stroke-width="1" stroke-dasharray="2,3"/>
					<text x="<?php echo (int) ( $pad_left - 6 ); ?>" y="<?php echo (float) ( $y + 4 ); ?>" text-anchor="end" fill="#999" font-size="11" font-family="system-ui, sans-serif"><?php echo (int) $val; ?></text>
				<?php endforeach; ?>

				<!-- Path -->
				<path d="<?php echo esc_attr( $path_d ); ?>" fill="none" stroke="#60a5fa" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>

				<!-- Points -->
				<?php foreach ( $points as $p ) :
					$col = LLMSTXT_Visibility_Score::tier_color( $p['total'] );
				?>
					<circle cx="<?php echo (float) $p['x']; ?>" cy="<?php echo (float) $p['y']; ?>" r="3.5" fill="<?php echo esc_attr( $col ); ?>" stroke="#fff" stroke-width="1.5">
						<title><?php echo esc_html( $p['date'] . ' — ' . $p['total'] . '/100' ); ?></title>
					</circle>
				<?php endforeach; ?>

				<!-- X-axis labels: first, middle, last -->
				<?php
				$x_labels = [
					0                          => $points[0]['date']         ?? '',
					(int) ( $count / 2 )       => $points[ (int) ( $count / 2 ) ]['date'] ?? '',
					$count - 1                 => $points[ $count - 1 ]['date'] ?? '',
				];
				foreach ( $x_labels as $idx => $date_str ) :
					if ( ! isset( $points[ $idx ] ) ) continue;
					$x = $points[ $idx ]['x'];
					// Format: "May 06"
					$formatted = $date_str ? date_i18n( 'M j', strtotime( $date_str ) ) : '';
				?>
					<text x="<?php echo (float) $x; ?>" y="<?php echo (int) ( $height - 8 ); ?>" text-anchor="middle" fill="#666" font-size="11" font-family="system-ui, sans-serif"><?php echo esc_html( $formatted ); ?></text>
				<?php endforeach; ?>
			</svg>
		</div>

		<div class="lvc-history-footer">
			<?php if ( $latest && isset( $latest['total'] ) ) :
				$latest_total = (int) $latest['total'];
				$latest_date  = $latest['date'] ?? '';
			?>
				<span class="lvc-history-stat">
					<strong><?php
						/* translators: %d = score */
						printf( esc_html__( 'Latest: %d', 'aiready-llms-txt-generator' ), (int) $latest_total );
					?></strong>
					<?php if ( $latest_date ) : ?>
						<span class="lvc-history-stat-meta">(<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $latest_date ) ) ); ?>)</span>
					<?php endif; ?>
				</span>
				<?php if ( $delta !== null ) :
					$sign  = $delta > 0 ? '+' : '';
					$class = $delta > 0 ? 'lvc-delta-up' : ( $delta < 0 ? 'lvc-delta-down' : 'lvc-delta-flat' );
				?>
					<span class="lvc-history-delta <?php echo esc_attr( $class ); ?>">
						<?php
						/* translators: %s = signed delta number */
						printf( esc_html__( '%s vs 7 days ago', 'aiready-llms-txt-generator' ), esc_html( $sign . $delta ) );
						?>
					</span>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
