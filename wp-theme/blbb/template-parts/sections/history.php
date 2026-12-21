<?php
/**
 * Photo beside one or two text columns ("Our History", "Our Impact").
 */

defined( 'ABSPATH' ) || exit;

$blbb_two = (bool) get_sub_field( 'text_2' );
?>
<div class="uk-section history-section">
	<div class="uk-container<?php echo $blbb_two ? '' : ' uk-container-small'; ?>">
		<div class="uk-child-width-1-<?php echo $blbb_two ? '3' : '2'; ?>@m uk-grid padding-20px" uk-grid>
			<div class="history-photo">
				<?php echo blbb_img( get_sub_field( 'image' ), array( 'alt' => '' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<div class="history-text">
				<h2><span><?php echo esc_html( get_sub_field( 'heading' ) ); ?></span></h2>
				<?php echo wpautop( esc_html( get_sub_field( 'text' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<?php if ( $blbb_two ) : ?>
				<div class="history-text history-text-2">
					<?php echo wpautop( esc_html( get_sub_field( 'text_2' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
