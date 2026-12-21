<?php
/**
 * Client testimonials slider with a photo on the right.
 */

defined( 'ABSPATH' ) || exit;

$blbb_quotes = array_values( array_filter( (array) get_sub_field( 'quotes' ), function ( $q ) {
	return ! empty( $q['quote'] );
} ) );
if ( ! $blbb_quotes ) {
	return;
}
?>
<div class="testimonial-section uk-section-default">
	<div class="uk-grid-collapse" uk-grid>
		<div class="uk-width-expand@m">
			<div class="testimonial-inner" uk-slider="autoplay: true; autoplay-interval: 6000">
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<p class="sup-text testimonial-eyebrow"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
				<?php endif; ?>
				<img src="<?php echo esc_url( blbb_asset( 'images/quote-mark.png' ) ); ?>" alt="" class="testimonial-mark" loading="lazy">
				<div class="uk-slider-container">
					<ul class="uk-slider-items uk-child-width-1-1">
						<?php foreach ( $blbb_quotes as $blbb_q ) : ?>
							<li>
								<blockquote class="testimonial-quote">
									<p><?php echo esc_html( $blbb_q['quote'] ); ?></p>
									<?php if ( ! empty( $blbb_q['name'] ) ) : ?>
										<footer><?php echo esc_html( $blbb_q['name'] ); ?></footer>
									<?php endif; ?>
								</blockquote>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php if ( count( $blbb_quotes ) > 1 ) : ?>
					<div class="testimonial-nav">
						<a href="#" class="testimonial-arrow" uk-slidenav-previous uk-slider-item="previous" aria-label="<?php esc_attr_e( 'Previous testimonial', 'blbb' ); ?>"></a>
						<ul class="uk-slider-nav uk-dotnav"></ul>
						<a href="#" class="testimonial-arrow" uk-slidenav-next uk-slider-item="next" aria-label="<?php esc_attr_e( 'Next testimonial', 'blbb' ); ?>"></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( get_sub_field( 'image' ) ) : ?>
			<div class="uk-width-1-3@m testimonial-image" style="<?php echo esc_attr( blbb_bg( get_sub_field( 'image' ), 'large' ) ); ?>" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
</div>
