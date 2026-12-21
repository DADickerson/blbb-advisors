<?php
/**
 * The newest BLBB Charitable articles as photo tiles.
 */

defined( 'ABSPATH' ) || exit;

$blbb_count = max( 2, min( 8, (int) ( get_sub_field( 'count' ) ? get_sub_field( 'count' ) : 4 ) ) );
$blbb_posts = get_posts( blbb_news_args( 'charitable', $blbb_count ) );
if ( ! $blbb_posts ) {
	return;
}
?>
<div class="uk-section-primary uk-text-center uk-text-contrast uk-padding uk-padding-remove-horizontal story-band">
	<h2 class="uk-margin-bottom padding-top"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
	<div class="uk-container-expand story-grid-wrap">
		<div class="story-grid uk-grid-collapse uk-child-width-1-2 uk-child-width-1-4@m" uk-grid>
			<?php foreach ( $blbb_posts as $blbb_p ) : ?>
				<div>
					<a href="<?php echo esc_url( get_permalink( $blbb_p ) ); ?>" class="story-card">
						<img src="<?php echo esc_url( blbb_post_image_url( $blbb_p->ID, 'medium_large' ) ); ?>" alt="" loading="lazy">
						<div class="overlay-home"><div class="overlay-home-text uk-text-left"><h3><?php echo esc_html( get_the_title( $blbb_p ) ); ?></h3></div></div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php echo blbb_link( get_sub_field( 'button' ), 'button', __( 'Read More', 'blbb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
