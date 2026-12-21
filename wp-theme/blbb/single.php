<?php
/**
 * One article. Money Notes articles get the newsletter masthead; Charitable articles link back
 * to Charitable News.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$blbb_charitable = blbb_is_charitable_post();
	$blbb_money      = blbb_is_money_notes();
	$blbb_cat        = blbb_post_category();
	$blbb_author     = blbb_acf_active() ? get_field( 'author_line' ) : '';
	$blbb_photo      = blbb_acf_active() ? get_field( 'author_photo' ) : 0;
	$blbb_back       = blbb_page_link( $blbb_charitable ? 'charitable/news' : 'news' );
	?>
	<div class="uk-position-relative page-hero hero-large article-hero" uk-slideshow="min-height:650; ratio:1200:650">
		<ul class="uk-slideshow-items">
			<li>
				<img src="<?php echo esc_url( has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : blbb_asset( 'images/hero-news-story.jpg' ) ); ?>" alt="" uk-cover>
				<div class="uk-position-cover hero-shade"></div>
				<div class="uk-container">
					<div class="hero-text uk-position-top-left uk-width-2-5@m uk-padding margin-top">
						<p class="uk-text-light uk-text-uppercase letter-spacing remove-bottom"><?php echo esc_html( $blbb_charitable ? __( 'BLBB Charitable', 'blbb' ) : __( 'BLBB News', 'blbb' ) ); ?></p>
						<?php if ( $blbb_money ) : ?>
							<p class="uk-text-light hero-heading hero-heading-sm"><?php esc_html_e( 'Money Notes', 'blbb' ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</li>
		</ul>
	</div>

	<div class="uk-section article-section">
		<div class="uk-container uk-container-small">
			<article <?php post_class( 'article-card' ); ?>>
				<?php if ( $blbb_author || $blbb_photo ) : ?>
					<div class="article-author">
						<?php echo blbb_img( $blbb_photo, array( 'alt' => '', 'class' => 'article-author-photo' ), 'medium' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php if ( $blbb_author ) : ?>
							<p class="article-author-name"><?php echo esc_html( $blbb_author ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $blbb_money ) : ?>
					<p class="uk-h2 uk-text-center article-title money-notes-title" aria-hidden="true">M<span class="mn-small">ONEY</span> <i>notes</i></p>
					<p class="article-meta"><?php esc_html_e( 'A Newsletter Focusing on Financial Topics', 'blbb' ); ?><?php echo ( blbb_acf_active() && get_field( 'edition' ) ) ? ' &nbsp;|&nbsp; ' . esc_html( get_field( 'edition' ) ) : ''; ?></p>
					<hr class="article-rule">
					<h1 class="article-subhead uk-text-center"><?php the_title(); ?></h1>
				<?php else : ?>
					<?php if ( $blbb_author || $blbb_photo ) : ?><hr class="article-rule"><?php endif; ?>
					<h1 class="uk-text-center article-title"><?php the_title(); ?></h1>
					<p class="article-meta"><?php echo esc_html( get_the_date() ); ?><?php echo $blbb_cat ? ' &nbsp;|&nbsp; ' . esc_html( $blbb_cat->name ) : ''; ?></p>
				<?php endif; ?>

				<div class="article-body">
					<?php the_content(); ?>
				</div>

				<div class="article-footer">
					<a href="<?php echo esc_url( $blbb_back ); ?>" class="custom-button-2 uk-text-uppercase">&larr; <?php echo esc_html( $blbb_charitable ? __( 'Back to Charitable News', 'blbb' ) : __( 'Back to News', 'blbb' ) ); ?></a>
					<a href="<?php echo esc_url( $blbb_charitable ? blbb_contact_url( 'charitable' ) : blbb_contact_url() ); ?>" class="custom-button-2 uk-text-uppercase"><?php echo esc_html( $blbb_charitable ? __( 'Contact BLBB Charitable', 'blbb' ) : __( 'Talk to an Advisor', 'blbb' ) ); ?></a>
				</div>
			</article>
		</div>
	</div>

	<?php
	$blbb_more = get_posts( blbb_news_args( 'charitable', 4, array( 'post__not_in' => array( get_the_ID() ) ) ) );
	if ( $blbb_more ) :
		?>
		<div class="uk-section-primary uk-text-center uk-text-contrast uk-margin-top uk-padding uk-padding-remove-horizontal story-band">
			<h2 class="uk-margin-bottom padding-top"><?php esc_html_e( 'Read the Latest from BLBB Charitable', 'blbb' ); ?></h2>
			<div class="uk-container-expand story-grid-wrap">
				<div class="story-grid uk-grid-collapse uk-child-width-1-2 uk-child-width-1-4@m" uk-grid>
					<?php foreach ( $blbb_more as $blbb_p ) : ?>
						<div>
							<a href="<?php echo esc_url( get_permalink( $blbb_p ) ); ?>" class="story-card">
								<img src="<?php echo esc_url( blbb_post_image_url( $blbb_p->ID, 'medium_large' ) ); ?>" alt="" loading="lazy">
								<div class="overlay-home"><div class="overlay-home-text uk-text-left"><h3><?php echo esc_html( get_the_title( $blbb_p ) ); ?></h3></div></div>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<a href="<?php echo esc_url( blbb_page_link( 'charitable/news' ) ); ?>" class="button"><?php esc_html_e( 'Read More', 'blbb' ); ?></a>
		</div>
	<?php endif; ?>

	<div class="uk-section uk-section-primary uk-text-contrast uk-text-center schedule-band">
		<div class="uk-container-alt">
			<h2><?php esc_html_e( 'Schedule a Meeting', 'blbb' ); ?></h2>
			<p class="schedule-text"><?php esc_html_e( 'Start a conversation and find out how BLBB can help you.', 'blbb' ); ?></p>
			<a href="<?php echo esc_url( blbb_contact_url() ); ?>" class="button"><?php esc_html_e( 'Let’s Talk', 'blbb' ); ?></a>
		</div>
	</div>
	<?php
endwhile;

get_footer();
