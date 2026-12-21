<?php
/**
 * Centered heading and intro text.
 */

defined( 'ABSPATH' ) || exit;
?>
<div<?php echo blbb_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="uk-section slide-section uk-section-large uk-padding-remove-bottom">
	<div class="uk-container-alt lets-talk uk-text-center">
		<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p class="width-62 uk-align-center uk-margin-large-bottom"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>
	</div>
</div>
