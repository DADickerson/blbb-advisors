<?php
/**
 * Photo on one half, heading, text and button on the other (grey background).
 */

defined( 'ABSPATH' ) || exit;

$blbb_right = 'right' === get_sub_field( 'image_side' );
?>
<div class="uk-section uk-section-muted uk-flex uk-flex-middle split-image" uk-grid>
	<div class="uk-width-1-1 uk-width-1-2@s split-photo">
		<?php echo blbb_img( get_sub_field( 'image' ), array( 'alt' => '', 'class' => 'uk-width-1-1@m split-height' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( get_sub_field( 'inner_image' ) ) : ?>
			<?php echo blbb_img( get_sub_field( 'inner_image' ), array( 'alt' => '', 'class' => 'uk-position-center inner-image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
	</div>
	<div class="uk-width-1-1 uk-width-expand@s uk-padding-large uk-align-center-left split-margin-remove-top<?php echo $blbb_right ? ' uk-flex-first@s' : ''; ?>">
		<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p class="text-msrgin-top"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>
		<?php blbb_plus_button( get_sub_field( 'button' ), 'dark' ); ?>
	</div>
</div>
