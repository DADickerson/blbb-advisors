<?php
/**
 * Hero for the News page: the featured article (newest sticky, else newest) over its photo.
 */

defined( 'ABSPATH' ) || exit;

$blbb_source = get_sub_field( 'source' ) ? get_sub_field( 'source' ) : 'blbb';
$blbb_id     = blbb_featured_post_id( $blbb_source );
$blbb_cat    = $blbb_id ? blbb_post_category( $blbb_id ) : null;
?>
<div class="uk-position-relative page-hero hero-large" uk-slideshow="min-height:650; ratio:1200:650">
	<ul class="uk-slideshow-items">
		<li>
			<img src="<?php echo esc_url( $blbb_id ? blbb_post_image_url( $blbb_id, 'full' ) : blbb_asset( 'images/hero-news.jpg' ) ); ?>" alt="" uk-cover>
			<div class="uk-position-cover hero-shade"></div>
			<div class="uk-container">
				<div class="hero-text uk-position-center-left width-45 uk-padding hero-text-large">
					<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
						<p class="uk-text-light uk-text-uppercase letter-spacing uk-margin-top remove-bottom"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $blbb_id ) : ?>
						<h1 class="uk-text-light hero-heading"><?php echo esc_html( get_the_title( $blbb_id ) ); ?></h1>
						<p class="uk-text-light"><span><?php echo esc_html( get_the_date( 'M j, Y', $blbb_id ) ); ?></span><?php if ( $blbb_cat ) : ?> | <span><?php echo esc_html( $blbb_cat->name ); ?></span><?php endif; ?></p>
						<?php blbb_plus_button( array( 'url' => get_permalink( $blbb_id ), 'title' => __( 'Read Article', 'blbb' ) ), 'light' ); ?>
					<?php else : ?>
						<h1 class="uk-text-light hero-heading"><?php echo esc_html( get_the_title() ); ?></h1>
					<?php endif; ?>
				</div>
			</div>
		</li>
	</ul>
</div>
