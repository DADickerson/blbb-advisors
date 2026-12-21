<?php
/**
 * Article list from Posts with category filter buttons and a photo that follows the hovered
 * article. BLBB News lists every article outside the Charitable category; BLBB Charitable lists
 * the articles in Charitable and filters by its sub-categories.
 */

defined( 'ABSPATH' ) || exit;

$blbb_source = get_sub_field( 'source' ) ? get_sub_field( 'source' ) : 'blbb';
$blbb_count  = max( 1, min( 50, (int) ( get_sub_field( 'count' ) ? get_sub_field( 'count' ) : 12 ) ) );
$blbb_extra  = array();
// The featured article already fills the hero above (Featured Article section of the same source),
// so it isn't listed twice. Read from the raw meta: a nested have_rows() would reset the section loop.
foreach ( (array) get_post_meta( get_the_ID(), 'sections', true ) as $blbb_i => $blbb_layout ) {
	if ( 'featured_post' === $blbb_layout ) {
		$blbb_fsource = get_post_meta( get_the_ID(), 'sections_' . $blbb_i . '_source', true );
		if ( ( $blbb_fsource ? $blbb_fsource : 'blbb' ) === $blbb_source ) {
			$blbb_extra['post__not_in'] = array( blbb_featured_post_id( $blbb_source ) );
		}
	}
}
$blbb_posts = get_posts( blbb_news_args( $blbb_source, $blbb_count, $blbb_extra ) );
$blbb_cats  = blbb_news_categories( $blbb_source );
?>
<div class="uk-section news-list-section">
	<div class="uk-container">
		<?php if ( count( $blbb_cats ) > 1 ) : ?>
			<ul class="news-filters" aria-label="<?php esc_attr_e( 'Filter articles', 'blbb' ); ?>">
				<li class="uk-active"><a href="#" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'blbb' ); ?></a></li>
				<?php foreach ( $blbb_cats as $blbb_cat ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $blbb_cat ) ); ?>" data-filter="<?php echo esc_attr( $blbb_cat->slug ); ?>" aria-pressed="false"><?php echo esc_html( $blbb_cat->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?>
			<h2 class="news-list-heading"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
		<?php endif; ?>
		<div class="uk-grid-large uk-flex-middle" uk-grid>
			<div class="uk-width-3-5@m">
				<?php if ( $blbb_posts ) : ?>
					<ul class="news-rows">
						<?php foreach ( $blbb_posts as $blbb_p ) : ?>
							<?php
							$blbb_pcat  = blbb_post_category( $blbb_p->ID );
							$blbb_slugs = wp_list_pluck( get_the_category( $blbb_p->ID ), 'slug' );
							?>
							<li class="news-row" data-category="<?php echo esc_attr( implode( ' ', $blbb_slugs ) ); ?>" data-image="<?php echo esc_url( blbb_post_image_url( $blbb_p->ID, 'large' ) ); ?>">
								<a href="<?php echo esc_url( get_permalink( $blbb_p ) ); ?>">
									<span class="news-meta"><?php echo esc_html( $blbb_pcat ? $blbb_pcat->name : '' ); ?><br><?php echo esc_html( get_the_date( 'F Y', $blbb_p ) ); ?></span>
									<span class="news-title"><?php echo esc_html( get_the_title( $blbb_p ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<p class="news-empty"<?php echo $blbb_posts ? ' hidden' : ''; ?>><?php esc_html_e( 'Nothing here yet — check back soon.', 'blbb' ); ?></p>
			</div>
			<?php if ( $blbb_posts ) : ?>
				<div class="uk-width-2-5@m uk-visible@m">
					<div class="news-photo" style="background-image:url('<?php echo esc_url( blbb_post_image_url( $blbb_posts[0]->ID, 'large' ) ); ?>');"></div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
