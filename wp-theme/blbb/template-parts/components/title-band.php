<?php
/**
 * Short photo hero with a title, for pages without sections, search, categories and 404.
 * $args: title, eyebrow, image (URL).
 */

defined( 'ABSPATH' ) || exit;

$blbb_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$blbb_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : get_bloginfo( 'name' );
$blbb_image   = ! empty( $args['image'] ) ? $args['image'] : blbb_asset( 'images/hero-news-story.jpg' );
?>
<div class="uk-position-relative page-hero hero-small" uk-slideshow="min-height:400; ratio:1200:400">
	<ul class="uk-slideshow-items">
		<li>
			<img src="<?php echo esc_url( $blbb_image ); ?>" alt="" uk-cover>
			<div class="uk-position-cover hero-shade hero-shade-deep"></div>
			<div class="uk-container">
				<div class="hero-text uk-position-center-left uk-padding hero-text-small">
					<?php if ( $blbb_eyebrow ) : ?>
						<p class="uk-text-light uk-text-uppercase letter-spacing remove-bottom"><?php echo esc_html( $blbb_eyebrow ); ?></p>
					<?php endif; ?>
					<h1 class="uk-text-light hero-heading"><?php echo esc_html( $blbb_title ); ?></h1>
				</div>
			</div>
		</li>
	</ul>
</div>
