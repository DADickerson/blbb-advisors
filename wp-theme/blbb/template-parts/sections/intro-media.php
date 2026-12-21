<?php
/**
 * Service page intro: photo, heading, text and a "Learn More" button.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section intro-media">
	<div class="uk-container uk-flex uk-flex-center">
		<div class="uk-margin-top uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<?php echo blbb_img( get_sub_field( 'image' ), array( 'alt' => '', 'class' => 'intro-media-photo' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<div class="uk-width-1-2@m">
				<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="text-msrgin-top width-70"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php blbb_plus_button( get_sub_field( 'button' ), 'dark' ); ?>
			</div>
		</div>
	</div>
</div>
