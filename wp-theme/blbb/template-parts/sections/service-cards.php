<?php
/**
 * Row of service cards (Services page).
 */

defined( 'ABSPATH' ) || exit;

$blbb_cards = array_filter( (array) get_sub_field( 'cards' ) );
if ( ! $blbb_cards ) {
	return;
}
?>
<div class="uk-section services-cards">
	<div class="uk-container">
		<div class="uk-grid-medium uk-child-width-1-1 uk-child-width-1-<?php echo (int) min( 4, count( $blbb_cards ) ); ?>@m uk-grid-match" uk-grid>
			<?php foreach ( $blbb_cards as $blbb_card ) : ?>
				<div>
					<div class="service-card">
						<h2><?php echo esc_html( $blbb_card['heading'] ); ?></h2>
						<?php if ( ! empty( $blbb_card['text'] ) ) : ?>
							<p><?php echo esc_html( $blbb_card['text'] ); ?></p>
						<?php endif; ?>
						<?php echo blbb_link( isset( $blbb_card['button'] ) ? $blbb_card['button'] : null, 'custom-button-2 uk-text-uppercase' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
