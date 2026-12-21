<?php
/**
 * Blue call-to-action band ("Schedule a Meeting", "Ready to Submit a Letter of Inquiry?").
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-text-contrast uk-text-center schedule-band">
	<div class="uk-container-alt lets-talk">
		<h2><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p class="schedule-text"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>
		<?php echo blbb_link( get_sub_field( 'button' ), 'button', __( 'Let’s Talk', 'blbb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</div>
