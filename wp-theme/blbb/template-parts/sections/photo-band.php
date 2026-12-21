<?php
/**
 * Heading and text over a photo with a blue gradient ("Outstanding Wealth Management Services",
 * "We Love What We Do", "Join Our Team", "Our Mission").
 */

defined( 'ABSPATH' ) || exit;

$blbb_split   = 'left' !== get_sub_field( 'layout' );
$blbb_buttons = array_filter( (array) get_sub_field( 'buttons' ) );
?>
<div<?php echo blbb_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="uk-section uk-section-large photo-band<?php echo $blbb_split ? ' photo-band-split' : ' photo-band-left'; ?>" style="<?php echo esc_attr( blbb_bg( get_sub_field( 'image' ) ) ); ?>">
	<div class="uk-position-cover photo-band-shade"></div>
	<div class="uk-container uk-text-light photo-band-inner">
		<div class="uk-grid uk-flex-middle" uk-grid>
			<?php if ( $blbb_split ) : ?>
				<div class="uk-width-1-2@m">
					<h2 class="split-heading title-width"><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				</div>
				<div class="uk-width-expand@m">
			<?php else : ?>
				<div class="uk-width-1-2@m">
					<h2 class="title-width photo-band-title"><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php endif; ?>
					<div class="photo-band-text"><?php echo wp_kses_post( get_sub_field( 'text' ) ); ?></div>
					<?php if ( $blbb_buttons ) : ?>
						<div class="uk-margin-top photo-band-buttons">
							<?php foreach ( $blbb_buttons as $blbb_btn ) : ?>
								<?php echo blbb_link( $blbb_btn['link'], 'custom-button uk-text-uppercase' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
		</div>
	</div>
</div>
