<?php
/**
 * Text on the left, photo carousel on the right with a strip previewing the next photo
 * ("Caring for the Community"). The carousel script is in assets/js/site.js.
 */

defined( 'ABSPATH' ) || exit;

$blbb_photos = array_filter( array_map( 'intval', (array) get_sub_field( 'photos' ) ) );
?>
<div<?php echo blbb_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="community-section" data-community>
	<div class="community-grid">
		<div class="community-text">
			<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
			<?php blbb_plus_button( get_sub_field( 'button' ), 'dark' ); ?>
		</div>
		<?php if ( $blbb_photos ) : ?>
			<div class="community-photos" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Photos', 'blbb' ); ?>">
				<div class="community-main">
					<?php foreach ( array_values( $blbb_photos ) as $blbb_i => $blbb_photo ) : ?>
						<?php echo blbb_img( $blbb_photo, array( 'class' => 'community-slide' . ( 0 === $blbb_i ? ' is-active' : '' ) ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php endforeach; ?>
					<?php if ( count( $blbb_photos ) > 1 ) : ?>
						<button type="button" class="community-arrow community-prev" aria-label="<?php esc_attr_e( 'Previous photo', 'blbb' ); ?>"><span uk-icon="icon: chevron-left; ratio: 1.5"></span></button>
						<button type="button" class="community-arrow community-next-mobile" aria-label="<?php esc_attr_e( 'Next photo', 'blbb' ); ?>"><span uk-icon="icon: chevron-right; ratio: 1.5"></span></button>
						<div class="community-dots"></div>
					<?php endif; ?>
				</div>
				<?php if ( count( $blbb_photos ) > 1 ) : ?>
					<button type="button" class="community-peek" aria-label="<?php esc_attr_e( 'Next photo', 'blbb' ); ?>">
						<img src="" alt="" class="community-peek-img">
						<span class="community-peek-overlay"></span>
						<span class="next-arrow"><span uk-icon="icon: chevron-right; ratio: 2"></span></span>
					</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
