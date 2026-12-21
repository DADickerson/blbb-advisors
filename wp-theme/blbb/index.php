<?php
/**
 * Fallback list (search results, category pages, anything without its own template).
 * The News pages themselves are regular pages built from sections.
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search words */
	$blbb_title = sprintf( __( 'Results for “%s”', 'blbb' ), get_search_query() );
	$blbb_brow  = __( 'Search', 'blbb' );
} elseif ( is_category() ) {
	$blbb_title = single_cat_title( '', false );
	$blbb_brow  = in_array( get_queried_object_id(), blbb_charitable_cat_ids(), true ) ? __( 'BLBB Charitable', 'blbb' ) : __( 'BLBB News', 'blbb' );
} else {
	$blbb_title = get_the_archive_title();
	$blbb_brow  = __( 'BLBB News', 'blbb' );
}
get_template_part( 'template-parts/components/title-band', null, array( 'title' => wp_strip_all_tags( $blbb_title ), 'eyebrow' => $blbb_brow ) );
?>
<div class="uk-section news-list-section">
	<div class="uk-container uk-container-small">
		<?php if ( is_search() ) : ?>
			<form class="search-again uk-margin-medium-bottom" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="search-again" class="uk-form-label"><?php esc_html_e( 'Search again', 'blbb' ); ?></label>
				<div class="uk-flex">
					<input id="search-again" class="uk-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
					<button type="submit" class="custom-button-2 uk-text-uppercase"><?php esc_html_e( 'Search', 'blbb' ); ?></button>
				</div>
			</form>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<ul class="news-rows search-rows">
				<?php
				while ( have_posts() ) :
					the_post();
					$blbb_cat = 'post' === get_post_type() ? blbb_post_category() : null;
					?>
					<li class="news-row">
						<a href="<?php the_permalink(); ?>">
							<span class="news-meta"><?php echo esc_html( 'post' === get_post_type() ? ( ( $blbb_cat ? $blbb_cat->name . ' · ' : '' ) . get_the_date( 'F Y' ) ) : __( 'Page', 'blbb' ) ); ?></span>
							<span class="news-title"><?php the_title(); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<div class="uk-margin-large-top"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p class="news-empty">
				<?php
				printf(
					/* translators: %s: contact page link */
					wp_kses( __( 'Nothing matched. Try another word, or <a href="%s">contact us</a>.', 'blbb' ), array( 'a' => array( 'href' => array() ) ) ),
					esc_url( blbb_contact_url() )
				);
				?>
			</p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
