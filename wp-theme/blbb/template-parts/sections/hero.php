<?php
/**
 * Hero: one or more photo slides. Home, page heroes, the rotating About hero (blue box quotes)
 * and the BLBB Charitable heroes (logo beside the heading).
 */

defined( 'ABSPATH' ) || exit;

$blbb_slides = array_values( array_filter( (array) get_sub_field( 'slides' ) ) );
if ( ! $blbb_slides ) {
	return;
}
$blbb_size    = get_sub_field( 'size' ) ? get_sub_field( 'size' ) : 'large';
$blbb_heights = array( 'home' => 600, 'large' => 650, 'small' => 400 );
$blbb_height  = isset( $blbb_heights[ $blbb_size ] ) ? $blbb_heights[ $blbb_size ] : 650;
$blbb_logo    = get_sub_field( 'logo' );
$blbb_many    = count( $blbb_slides ) > 1;
$blbb_options = sprintf( 'min-height:%1$d; ratio:1200:%1$d', $blbb_height );
if ( $blbb_many && get_sub_field( 'autoplay' ) ) {
	$blbb_options .= '; autoplay: true; autoplay-interval: 7000; pause-on-hover: true';
}
?>
<div class="uk-position-relative page-hero hero-<?php echo esc_attr( $blbb_size ); ?><?php echo $blbb_logo ? ' hero-has-logo' : ''; ?><?php echo $blbb_many ? ' about-slides' : ''; ?>" uk-slideshow="<?php echo esc_attr( $blbb_options ); ?>">
	<ul class="uk-slideshow-items">
		<?php foreach ( $blbb_slides as $blbb_i => $blbb_slide ) : ?>
			<li>
				<?php echo blbb_img( $blbb_slide['image'], array( 'alt' => '', 'uk-cover' => '', 'loading' => $blbb_i ? 'lazy' : false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="uk-position-cover hero-shade<?php echo $blbb_logo || 'small' === $blbb_size ? ' hero-shade-deep' : ''; ?>"></div>
				<div class="uk-container">
					<?php if ( $blbb_logo ) : ?>
						<div class="uk-position-center-left uk-flex uk-flex-center hero-logo-row">
							<?php echo blbb_img( $blbb_logo, array( 'alt' => '', 'class' => 'charitable-hero', 'loading' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<div class="hero-text<?php echo 'small' === $blbb_size ? '' : ' width-20 minus-margin-top'; ?>">
					<?php else : ?>
						<div class="hero-text uk-position-center-left uk-padding hero-text-<?php echo esc_attr( $blbb_size ); ?><?php echo ( 'home' === $blbb_size || $blbb_many ) ? ' uk-width-2-5@m' : ''; ?>">
					<?php endif; ?>
							<?php if ( ! empty( $blbb_slide['eyebrow'] ) ) : ?>
								<p class="<?php echo 'home' === $blbb_size ? 'uk-text-lead uk-text-light sup-text uk-text-uppercase' : 'uk-text-light uk-text-uppercase letter-spacing uk-margin-top remove-bottom'; ?>"><?php echo esc_html( $blbb_slide['eyebrow'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $blbb_slide['heading'] ) ) : ?>
								<<?php echo esc_attr( 0 === $blbb_i ? 'h1' : 'p' ); ?> class="uk-text-light hero-heading"><?php echo blbb_heading( $blbb_slide['heading'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo esc_attr( 0 === $blbb_i ? 'h1' : 'p' ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $blbb_slide['text'] ) ) : ?>
								<p class="uk-text-light hero-sub"><?php echo esc_html( $blbb_slide['text'] ); ?></p>
							<?php endif; ?>
							<?php blbb_plus_button( isset( $blbb_slide['button'] ) ? $blbb_slide['button'] : null, 'light' ); ?>
						</div>
					<?php if ( $blbb_logo ) : ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $blbb_slide['quote'] ) ) : ?>
					<div class="blue-box uk-position-bottom-right"><p><?php echo esc_html( $blbb_slide['quote'] ); ?></p></div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $blbb_many ) : ?>
		<ul class="uk-slideshow-nav uk-dotnav abouthero-dots"></ul>
	<?php endif; ?>
</div>
