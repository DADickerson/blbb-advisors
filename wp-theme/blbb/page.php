<?php
/**
 * Pages are built from ACF sections. A page without sections gets a title band and its content.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! blbb_render_sections() ) {
		get_template_part( 'template-parts/components/title-band', null, array( 'title' => get_the_title() ) );
		echo '<div class="uk-section article-section"><div class="uk-container uk-container-small"><div class="article-card article-body">';
		the_content();
		echo '</div></div></div>';
	}
endwhile;

get_footer();
