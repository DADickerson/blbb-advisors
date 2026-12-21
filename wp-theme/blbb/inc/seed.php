<?php
/**
 * Tools > BLBB Setup: one click imports the approved static-site content into WordPress
 * (photos, pages and their sections, team members, articles, menus and Site Settings).
 *
 * Safe to run again: anything that already exists with the same slug or title is left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'admin_menu', function () {
	add_management_page( __( 'BLBB Setup', 'blbb' ), __( 'BLBB Setup', 'blbb' ), 'manage_options', 'blbb-setup', 'blbb_seed_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'blbb_seeded' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_blbb-setup' === $screen->id ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'The BLBB Advisors theme is active.', 'blbb' ),
		esc_url( admin_url( 'tools.php?page=blbb-setup' ) ),
		esc_html__( 'Import the site content', 'blbb' )
	);
} );

function blbb_seed_screen() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BLBB Setup', 'blbb' ); ?></h1>
		<?php
		$report = get_transient( 'blbb_seed_report' );
		if ( isset( $_GET['blbb_seeded'] ) && $report ) : // phpcs:ignore WordPress.Security.NonceVerification
			delete_transient( 'blbb_seed_report' );
			?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Import finished.', 'blbb' ); ?></strong></p><ul style="list-style:disc; margin-left:20px;">
				<?php foreach ( $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'This imports the approved BLBB content: photos into the Media Library; the BLBB Advisors and BLBB Charitable pages with all their sections; the team; sample articles for BLBB News and Charitable News; the main and footer menus; and Site Settings. It also sets Home as the front page.', 'blbb' ); ?></p>
		<p><?php esc_html_e( 'Anything that already exists with the same name is left alone, so it is safe to run more than once.', 'blbb' ); ?></p>

		<?php if ( ! function_exists( 'update_field' ) || ! function_exists( 'acf_add_options_page' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Activate Advanced Custom Fields PRO first.', 'blbb' ); ?></p></div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="blbb_seed">
				<?php wp_nonce_field( 'blbb_seed' ); ?>
				<?php submit_button( get_option( 'blbb_seeded' ) ? __( 'Run the import again', 'blbb' ) : __( 'Import content', 'blbb' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_blbb_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'blbb' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'blbb_seed' );
	if ( ! function_exists( 'update_field' ) ) {
		wp_die( esc_html__( 'Advanced Custom Fields PRO must be active.', 'blbb' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$report = blbb_seed();
	update_option( 'blbb_seeded', time(), false );
	set_transient( 'blbb_seed_report', $report, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=blbb-setup&blbb_seeded=1' ) );
	exit;
} );

/* ----------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

/** Imports assets/images/{file} into the Media Library once and returns its ID. */
function blbb_seed_img( $file, $alt = '' ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_blbb_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $existing ) {
		return $cache[ $file ] = (int) $existing[0];
	}
	$src = BLBB_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return $cache[ $file ] = 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return $cache[ $file ] = 0;
	}
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $cache[ $file ] = 0;
	}
	update_post_meta( $id, '_blbb_seed_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $cache[ $file ] = (int) $id;
}

/** URL for a seeded page key ("about#team", "contact?subject=careers"), or an absolute/tel/mailto/# link as given. */
function blbb_seed_url( $target ) {
	if ( preg_match( '/^(https?:|tel:|mailto:|#)/', $target ) ) {
		return $target;
	}
	$hash  = '';
	$query = '';
	if ( false !== strpos( $target, '#' ) ) {
		list( $target, $hash ) = explode( '#', $target, 2 );
		$hash = '#' . $hash;
	}
	if ( false !== strpos( $target, '?' ) ) {
		list( $target, $query ) = explode( '?', $target, 2 );
		$query = '?' . $query;
	}
	$pages = isset( $GLOBALS['blbb_seed_pages'] ) ? $GLOBALS['blbb_seed_pages'] : array();
	if ( 'home' === $target ) {
		$url = home_url( '/' );
	} elseif ( ! empty( $pages[ $target ] ) ) {
		$url = get_permalink( $pages[ $target ] );
	} else {
		$url = home_url( '/' . $target . '/' );
	}
	return $url . $query . $hash;
}

function blbb_seed_link( $target, $title, $new_tab = false ) {
	return array( 'url' => blbb_seed_url( $target ), 'title' => $title, 'target' => $new_tab ? '_blank' : '' );
}

function blbb_seed_find( $post_type, $title ) {
	$found = get_posts( array(
		'post_type'   => $post_type,
		'post_status' => 'any',
		'title'       => $title,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/** A category by slug, created when missing. Returns its ID. */
function blbb_seed_cat( $slug, $name, $parent = 0 ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$made = wp_insert_term( $name, 'category', array( 'slug' => $slug, 'parent' => $parent ) );
	return is_wp_error( $made ) ? 0 : (int) $made['term_id'];
}

function blbb_seed_group( $slug, $name ) {
	$term = get_term_by( 'slug', $slug, 'team_group' );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$made = wp_insert_term( $name, 'team_group', array( 'slug' => $slug ) );
	return is_wp_error( $made ) ? 0 : (int) $made['term_id'];
}

/* ----------------------------------------------------------------------
 * The import
 * ---------------------------------------------------------------------- */

function blbb_seed() {
	$report = array();

	if ( '' === get_option( 'permalink_structure' ) && ! defined( 'BLBB_KEEP_PLAIN_LINKS' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}

	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $found && 'trash' !== $found->post_status ) {
			wp_trash_post( $found->ID );
			$report[] = sprintf( 'Moved WordPress sample %s "%s" to the trash.', $sample[1], $found->post_title );
		}
	}

	// key => [title, slug, parent key, menu order]
	$pages = array(
		'home'                  => array( 'Home', 'home', '', 0 ),
		'about'                 => array( 'Who We Are', 'about', '', 1 ),
		'our-approach'          => array( 'Our Approach', 'our-approach', '', 2 ),
		'services'              => array( 'Services', 'services', '', 3 ),
		'individuals-families'  => array( 'Individuals & Families', 'individuals-families', 'services', 0 ),
		'businesses'            => array( 'Businesses & Corporations', 'businesses-corporations', 'services', 1 ),
		'endowments'            => array( 'Endowments & Nonprofits', 'endowments-nonprofits', 'services', 2 ),
		'charitable'            => array( 'BLBB Charitable', 'charitable', '', 4 ),
		'charitable-about'      => array( 'About BLBB Charitable', 'about', 'charitable', 0 ),
		'charitable-news'       => array( 'Charitable News', 'news', 'charitable', 1 ),
		'charitable-impact'     => array( 'Impact', 'impact', 'charitable', 2 ),
		'news'                  => array( 'News', 'news', '', 5 ),
		'contact'               => array( 'Contact', 'contact', '', 6 ),
		'client-portal'         => array( 'Client Portal', 'client-portal', '', 7 ),
	);
	$GLOBALS['blbb_seed_pages'] = array();
	$created                    = array();
	foreach ( $pages as $key => $page ) {
		$parent_id = $page[2] && ! empty( $GLOBALS['blbb_seed_pages'][ $page[2] ] ) ? $GLOBALS['blbb_seed_pages'][ $page[2] ] : 0;
		$path      = $parent_id ? get_page_uri( $parent_id ) . '/' . $page[1] : $page[1];
		$existing  = get_page_by_path( $path );
		if ( $existing ) {
			$GLOBALS['blbb_seed_pages'][ $key ] = (int) $existing->ID;
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $page[0],
			'post_name'   => $page[1],
			'post_parent' => $parent_id,
			'menu_order'  => $page[3],
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			$GLOBALS['blbb_seed_pages'][ $key ] = (int) $id;
			$created[ $key ]                    = (int) $id;
		}
	}
	$report[] = $created ? sprintf( 'Created %d pages: %s.', count( $created ), implode( ', ', array_map( function ( $k ) use ( $pages ) {
		return $pages[ $k ][0];
	}, array_keys( $created ) ) ) ) : 'All pages already existed.';

	// Team and articles first: the sections link to them.
	$report = array_merge( $report, blbb_seed_team(), blbb_seed_posts() );

	$sections = blbb_seed_sections();
	$filled   = 0;
	foreach ( $sections as $key => $rows ) {
		$id = isset( $GLOBALS['blbb_seed_pages'][ $key ] ) ? $GLOBALS['blbb_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'sections', true ) ) {
			update_field( 'field_blbb_page_sections', $rows, $id );
			$filled++;
		}
	}
	$report[] = $filled ? sprintf( 'Added sections to %d pages.', $filled ) : 'Every page already had sections (left as they were).';

	$descriptions = array(
		'home'                 => 'BLBB Advisors is a family-oriented financial advisory firm in Montgomeryville, PA, providing financial planning and wealth management since 1964.',
		'about'                => 'Meet the BLBB Advisors team: six decades of financial guidance built on integrity, close collaboration and community service.',
		'our-approach'         => 'Plan. Invest. Succeed.® BLBB is an independent firm that researches and manages your investments in-house under a fiduciary standard.',
		'services'             => 'Financial planning and investment management for individuals and families, businesses and corporations, and endowments and nonprofits.',
		'individuals-families' => 'Retirement, estate and family planning plus personalized investment management for individuals and families.',
		'businesses'           => 'Business retirement plans and entrepreneurial advisory services that help owners grow, protect and transition their companies.',
		'endowments'           => 'Investment policy, portfolio management and board support for endowments, foundations and nonprofit organizations.',
		'charitable'           => 'BLBB Charitable invests in nonprofits whose education and leadership programs create stronger, thriving communities.',
		'contact'              => 'Contact BLBB Advisors in Montgomeryville, PA to schedule a meeting with a financial advisor.',
	);
	foreach ( $descriptions as $key => $desc ) {
		$id = isset( $GLOBALS['blbb_seed_pages'][ $key ] ) ? $GLOBALS['blbb_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'meta_description', true ) ) {
			update_field( 'field_blbb_seo_meta_description', $desc, $id );
		}
	}

	if ( ! empty( $GLOBALS['blbb_seed_pages']['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $GLOBALS['blbb_seed_pages']['home'] );
		$report[] = 'Home is now the front page.';
	}

	if ( ! get_option( 'blbb_options_seeded' ) ) {
		blbb_seed_options();
		update_option( 'blbb_options_seeded', 1, false );
		$report[] = 'Filled in Site Settings (contact details, form topics, footer).';
	}

	$report = array_merge( $report, blbb_seed_menus() );
	flush_rewrite_rules();
	return $report;
}

function blbb_seed_options() {
	$o = 'option';
	update_field( 'field_blbb_opt_phone', '215-634-9100', $o );
	update_field( 'field_blbb_opt_email', 'email@blbb.com', $o );
	update_field( 'field_blbb_opt_address', "103 Montgomery Ave,\nMontgomeryville, PA 18936", $o );
	update_field( 'field_blbb_opt_hours', 'Hours coming soon', $o );
	update_field( 'field_blbb_opt_form_email', get_option( 'admin_email' ), $o );
	update_field( 'field_blbb_opt_subjects', "individuals : Individuals & Families\nbusiness : Businesses & Corporations\nnonprofit : Endowments & Nonprofits\ncharitable : BLBB Charitable / Grants\ncareers : Careers\nother : Something else", $o );
	update_field( 'field_blbb_opt_copyright_name', 'BLBB Advisors', $o );
	update_field( 'field_blbb_opt_disclosure', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', $o );
}

/* ----------------------------------------------------------------------
 * Team
 * ---------------------------------------------------------------------- */

function blbb_seed_team() {
	$groups = array(
		'financial-advisors' => blbb_seed_group( 'financial-advisors', 'Financial Advisors' ),
		'planners'           => blbb_seed_group( 'planners', 'Financial Planners' ),
		'client-services'    => blbb_seed_group( 'client-services', 'Client Services' ),
		'charitable-team'    => blbb_seed_group( 'charitable-team', 'Charitable Team' ),
		'board'              => blbb_seed_group( 'board', 'Board of Directors' ),
	);
	$GLOBALS['blbb_seed_groups'] = $groups;

	// [name, job title, photo, groups, order]
	$people = array(
		array( 'Edward J. Barnes', 'Financial Advisor & Director of Retirement Plans', 'person-2.jpg', array( 'financial-advisors' ), 0 ),
		array( 'Financial Advisor', 'Financial Advisor', 'person-1.jpg', array( 'financial-advisors' ), 1 ),
		array( 'Financial Planner', 'Financial Planner', '', array( 'planners' ), 0 ),
		array( 'Financial Planner 2', 'Financial Planner', '', array( 'planners' ), 1 ),
		array( 'Bonnie Bell, PHR, SHRM-CP', 'Director of Brand Management', 'person-3.jpg', array( 'client-services' ), 0 ),
		array( 'Maisha K. Bell', 'Senior Client Service Administrator', 'person-4.jpg', array( 'client-services' ), 1 ),
		array( 'Clifford P. Haugen, CFA', 'President', 'charitable-person1.jpg', array( 'charitable-team', 'board' ), 0 ),
		array( 'John T. Lawton', 'Vice President', 'charitable-person2.jpg', array( 'charitable-team', 'board' ), 1 ),
		array( 'Laura W. Brewer, Esq.', 'Vice President', 'charitable-person3.jpg', array( 'charitable-team', 'board' ), 2 ),
		array( 'Diana Doherty', 'Director', 'charitable-person4.jpg', array( 'charitable-team', 'board' ), 3 ),
	);
	$made = 0;
	foreach ( $people as $p ) {
		if ( blbb_seed_find( 'team', $p[0] ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'team',
			'post_status' => 'publish',
			'post_title'  => $p[0],
			'menu_order'  => $p[4],
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, 'job_title', $p[1] );
		update_post_meta( $id, '_job_title', 'field_blbb_team_job_title' );
		if ( $p[2] ) {
			set_post_thumbnail( $id, blbb_seed_img( $p[2], $p[0] ) );
		}
		wp_set_object_terms( $id, array_map( function ( $g ) use ( $groups ) {
			return $groups[ $g ];
		}, $p[3] ), 'team_group' );
		$made++;
	}
	return array( $made ? sprintf( 'Added %d team members in 5 groups.', $made ) : 'Team members already existed.' );
}

/* ----------------------------------------------------------------------
 * Articles
 * ---------------------------------------------------------------------- */

function blbb_seed_article_body( $lead = '' ) {
	$img = blbb_seed_img( 'newsstory-img.jpg' );
	$src = $img ? wp_get_attachment_image_url( $img, 'large' ) : '';
	return implode( "\n\n", array(
		'<p class="article-lead">' . ( $lead ? esc_html( $lead ) : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.' ) . '</p>',
		'<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>',
		$src ? '<figure class="article-figure"><img src="' . esc_url( $src ) . '" alt=""><figcaption>Photo caption</figcaption></figure>' : '',
		'<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.</p>',
		'<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>',
		'<h3 class="article-subhead">Optional subheading</h3>',
		'<p>Lorem ipsum dolor sit amet.</p>',
	) );
}

function blbb_seed_posts() {
	$c = array();
	$c['additional-resources'] = blbb_seed_cat( 'additional-resources', 'Additional Resources' );
	$c['money-notes']          = blbb_seed_cat( 'money-notes', 'Money Notes', $c['additional-resources'] );
	$c['company-news']         = blbb_seed_cat( 'company-news', 'Company News' );
	$c['economic-review']      = blbb_seed_cat( 'economic-review', 'Economic Review' );
	$c['events']               = blbb_seed_cat( 'events', 'Events' );
	$c['charitable']           = blbb_seed_cat( 'charitable', 'Charitable' );
	$c['stories']              = blbb_seed_cat( 'stories', 'Stories', $c['charitable'] );
	$c['grants']               = blbb_seed_cat( 'grants', 'Grants', $c['charitable'] );
	$c['charitable-events']    = blbb_seed_cat( 'charitable-events', 'Events', $c['charitable'] );

	// [title, date, categories, image, sticky, edition]
	$posts = array(
		array( 'Money Notes, a newsletter focusing on financial topics', '2024-02-01', array( 'additional-resources', 'money-notes' ), 'hero-moneynotes.jpg', false, 'February 2024 Edition' ),
		array( 'Choosing a Philanthropic Path: Private Foundations vs Donor Advised Funds', '2023-12-01', array( 'additional-resources', 'money-notes' ), 'hero-news.jpg', true, 'December 2023 Edition' ),
		array( 'Company news article title', '2023-11-15', array( 'company-news' ), 'about-img.jpg', false, '' ),
		array( 'Quarterly economic review title', '2023-10-15', array( 'economic-review' ), 'news-img.png', false, '' ),
		array( 'Upcoming event title', '2023-09-15', array( 'events' ), 'the-latest1.jpg', false, '' ),
		array( 'Second company news article title', '2023-08-15', array( 'company-news' ), 'home-img2.jpg', false, '' ),
		array( 'Summer Interns in the Community', '2024-01-20', array( 'charitable', 'stories' ), 'blbb-charitable1.jpg', false, '' ),
		array( 'The Strength of Nonprofit Partnerships', '2024-01-10', array( 'charitable', 'stories' ), 'blbb-charitable2.jpg', false, '' ),
		array( 'Nonprofits Through Multi-Year Funding', '2023-12-20', array( 'charitable', 'grants' ), 'blbb-charitable3.jpg', false, '' ),
		array( 'Financial Counseling to Montgomery County Families', '2023-12-10', array( 'charitable', 'stories' ), 'blbb-charitable4.jpg', false, '' ),
		array( 'Volunteer event title', '2023-11-20', array( 'charitable', 'charitable-events' ), 'charitable-news.jpg', false, '' ),
	);
	$made   = 0;
	$sticky = array();
	foreach ( $posts as $p ) {
		if ( blbb_seed_find( 'post', $p[0] ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $p[0],
			'post_date'     => $p[1] . ' 09:00:00',
			'post_content'  => blbb_seed_article_body(),
			'post_excerpt'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do.',
			'post_category' => array_map( function ( $k ) use ( $c ) {
				return $c[ $k ];
			}, $p[2] ),
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		set_post_thumbnail( $id, blbb_seed_img( $p[3] ) );
		update_field( 'field_blbb_post_author_line', 'Author Name, Title', $id );
		update_field( 'field_blbb_post_author_photo', blbb_seed_img( in_array( 'money-notes', $p[2], true ) ? 'moneynotes-placeholder.jpg' : 'newsstory-placeholder.jpg' ), $id );
		if ( $p[5] ) {
			update_field( 'field_blbb_post_edition', $p[5], $id );
		}
		if ( $p[4] ) {
			$sticky[] = $id;
		}
		$made++;
	}
	if ( $sticky ) {
		update_option( 'sticky_posts', array_values( array_unique( array_merge( (array) get_option( 'sticky_posts' ), $sticky ) ) ) );
	}
	return array( $made ? sprintf( 'Added %d sample articles (6 BLBB News, 5 Charitable) and their categories.', $made ) : 'Articles already existed.' );
}

/* ----------------------------------------------------------------------
 * Page sections (from the static pages)
 * ---------------------------------------------------------------------- */

function blbb_seed_schedule( $text = 'Start a conversation and find out how BLBB can help you.' ) {
	return array( 'acf_fc_layout' => 'schedule', 'heading' => 'Schedule a Meeting', 'text' => $text, 'button' => blbb_seed_link( 'contact', 'Let’s Talk' ) );
}

function blbb_seed_loi( $guidelines = true ) {
	return array(
		'acf_fc_layout' => 'schedule',
		'heading'       => 'Ready to Submit a Letter of Inquiry?',
		'text'          => $guidelines ? 'Learn how BLBB Charitable grants work and whether your organization qualifies.' : '',
		'button'        => $guidelines ? blbb_seed_link( 'charitable#grants', 'Grant Guidelines' ) : blbb_seed_link( 'contact?subject=charitable', 'Submit Now' ),
	);
}

function blbb_seed_stories() {
	return array( 'acf_fc_layout' => 'charitable_stories', 'heading' => 'Read the Latest from BLBB Charitable', 'count' => 4, 'button' => blbb_seed_link( 'charitable-news', 'Read More' ) );
}

function blbb_seed_hero( $size, $image, $eyebrow, $heading, $text = '', $button = null, $logo = false ) {
	return array(
		'acf_fc_layout' => 'hero',
		'size'          => $size,
		'logo'          => $logo ? blbb_seed_img( 'charitable-news-logo.png', 'BLBB Charitable' ) : '',
		'autoplay'      => 1,
		'slides'        => array( array(
			'image'   => blbb_seed_img( $image ),
			'eyebrow' => $eyebrow,
			'heading' => $heading,
			'text'    => $text,
			'button'  => $button ? $button : '',
			'quote'   => '',
		) ),
	);
}

function blbb_seed_col( $html ) {
	return array( 'content' => $html );
}

function blbb_seed_checks( array $items ) {
	return '<ul class="check-list"><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}

function blbb_seed_resource( $title, $text, $link_label ) {
	return '<p><b>' . $title . '</b></p><p>' . $text . '</p><p><a href="#" class="text-link">' . $link_label . ' &rarr;</a></p>';
}

function blbb_seed_sections() {
	$schedule_long = 'Would you like to learn more about our approach and services? Please reach out and we’ll set up a meeting with you. Let’s talk. You’ll like what we have to say.';
	$intro_btn     = blbb_seed_link( '#details', 'Learn More' );
	$plain         = function ( $text ) {
		return '<p>' . $text . '</p>';
	};

	$s = array();

	$s['home'] = array(
		blbb_seed_hero( 'home', 'hero-home.jpg', 'financial advisor Philadelphia', 'Your Success is Meant to be Enjoyed', 'As financial advisors, we know you’ve worked hard to get where you are. That’s why we work hard to get you where you want to go.', blbb_seed_link( 'contact', 'Schedule Today' ) ),
		array(
			'acf_fc_layout' => 'split_image',
			'image'         => blbb_seed_img( 'home-img1.jpg' ),
			'inner_image'   => blbb_seed_img( 'home-inside1.png' ),
			'image_side'    => 'left',
			'heading'       => 'Financial Planning and Wealth Management Since 1964',
			'text'          => 'When you choose BLBB, you’re working with a close-knit, family-oriented firm with a 60-year track record of protecting and growing our client’s wealth. That’s generations of BLBB advisors faithfully serving generations of families. Aside from being stewards focused on your financial goals, we’re nonprofits board members, arborists and Eagles fans (Go Birds!).',
			'button'        => blbb_seed_link( 'contact', 'Schedule Today' ),
		),
		array(
			'acf_fc_layout' => 'photo_band',
			'anchor'        => '',
			'image'         => blbb_seed_img( 'home-section.jpg' ),
			'layout'        => 'split',
			'heading'       => 'Outstanding Wealth Management Services that Stand Apart',
			'text'          => '<p>Whether it’s for your <b>family</b>, your <b>business</b>, or a <b>nonprofit</b> organization, BLBB has a wide range of expert financial advisory services to address your needs. Providing peace of mind means surpassing expectations. And we do it every day.</p>',
			'buttons'       => array( array( 'link' => blbb_seed_link( 'our-approach', 'Our Approach' ) ), array( 'link' => blbb_seed_link( 'services', 'Our Services' ) ) ),
		),
		array(
			'acf_fc_layout' => 'testimonials',
			'eyebrow'       => 'Our Clients’ Experience in their Own Words',
			'image'         => blbb_seed_img( 'news-img.png', 'Philadelphia skyline' ),
			'quotes'        => array(
				array( 'quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut.', 'name' => 'Client Name, Business, Client Since 1985' ),
				array( 'quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.', 'name' => 'Client Name, Client Since 1998' ),
				array( 'quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.', 'name' => 'Client Name, Organization, Client Since 2005' ),
			),
		),
		blbb_seed_schedule(),
		blbb_seed_stories(),
	);

	$s['about'] = array(
		array(
			'acf_fc_layout' => 'hero',
			'size'          => 'large',
			'logo'          => '',
			'autoplay'      => 1,
			'slides'        => array(
				array( 'image' => blbb_seed_img( 'about-hero.jpg' ), 'eyebrow' => 'BLBB Financial Advisors', 'heading' => 'A Commitment to Service Six Decades in the Making', 'text' => 'One constant in our 60-year journey has been operating with integrity.', 'button' => blbb_seed_link( 'contact', 'Schedule Today' ), 'quote' => 'From day one, BLBB founders Frank Burke & Nick Lawton were devoted to “helping people build tomorrow’s financial security through sound investments today.”' ),
				array( 'image' => blbb_seed_img( 'about2-hero.jpg' ), 'eyebrow' => 'BLBB Financial Advisors', 'heading' => 'A Commitment to Service Six Decades in the Making', 'text' => 'One constant in our 60-year journey has been operating with integrity.', 'button' => blbb_seed_link( 'contact', 'Schedule Today' ), 'quote' => 'Today’s BLBB team has inherited their legacy and continues to provide the level of service we were founded on.' ),
				array( 'image' => blbb_seed_img( 'about3-hero.jpg' ), 'eyebrow' => 'BLBB Financial Advisors', 'heading' => 'A Commitment to Service Six Decades in the Making', 'text' => 'One constant in our 60-year journey has been operating with integrity.', 'button' => blbb_seed_link( 'contact', 'Schedule Today' ), 'quote' => 'We take pride in our work with our clients, their children and even their grandchildren, helping them enjoy success for generations.' ),
			),
		),
		array(
			'acf_fc_layout' => 'photo_band',
			'anchor'        => '',
			'image'         => blbb_seed_img( 'about-section.jpg' ),
			'layout'        => 'split',
			'heading'       => 'We Love What We Do',
			'text'          => '<p>Securing the future for future generations has driven us for the last 60 years. It has formed personal client relationships and allowed us to be part of your life. As you have grown, we have grown. BLBB has developed resources, implemented new services, expanded our team, and kept our focus on what’s most important: your success.</p>',
			'buttons'       => array(),
		),
		array(
			'acf_fc_layout' => 'team',
			'anchor'        => 'team',
			'columns'       => '2',
			'heading'       => 'Meet Your Team',
			'text'          => 'At BLBB Advisors, we are not only deeply rooted in the industry, but we have decades of experience working alongside each other. It’s this close familiarity and collaboration. Our advisors typically have an average of 30 years of industry experience, and many come from other professional backgrounds that provide valuable insights to better serve our clients.',
			'tabs'          => array(
				array( 'label' => 'Financial Advisors', 'group' => $GLOBALS['blbb_seed_groups']['financial-advisors'], 'anchor' => 'team-advisors' ),
				array( 'label' => 'Planners', 'group' => $GLOBALS['blbb_seed_groups']['planners'], 'anchor' => 'team-planners' ),
				array( 'label' => 'Client Services', 'group' => $GLOBALS['blbb_seed_groups']['client-services'], 'anchor' => 'team-client-services' ),
			),
		),
		array(
			'acf_fc_layout' => 'photo_band',
			'anchor'        => 'careers',
			'image'         => blbb_seed_img( 'about-section2.jpg' ),
			'layout'        => 'split',
			'heading'       => 'Join Our Team',
			'text'          => '<p>We are excited to have creative, caring, innovative, and engaged individuals join our team.</p><p>If you are looking to join a dynamic financial advisory firm that is committed to providing clients with best-in-class asset management and financial planning and guidance services, please check out our openings. Even if we do not have any current openings posted, we would still like to hear from you.</p><p><b>Available Positions:</b> Financial Advisor Associate</p>',
			'buttons'       => array( array( 'link' => blbb_seed_link( 'contact?subject=careers', 'Let’s Talk' ) ) ),
		),
		array(
			'acf_fc_layout' => 'community',
			'anchor'        => 'community',
			'heading'       => 'Caring for the Community',
			'text'          => '<p>Whether serving on the boards of local and regional nonprofits, or supporting causes through time and talent, we are proud to positively impact our community.</p><p>BLBB Charitable is the giving arm of BLBB Advisors, supporting initiatives that help people discover their true potential through education leadership opportunities. Click the link below to learn more about BLBB Charitable.</p>',
			'button'        => blbb_seed_link( 'charitable', 'BLBB Charitable' ),
			'photos'        => array(
				blbb_seed_img( 'about-img.jpg', 'BLBB team members volunteering at Impact Day' ),
				blbb_seed_img( 'blbb-charitable1.jpg', 'Summer interns volunteering in the community' ),
				blbb_seed_img( 'blbb-charitable2.jpg', 'BLBB Charitable nonprofit partners' ),
				blbb_seed_img( 'blbb-charitable3.jpg', 'A speaker at a BLBB Charitable event' ),
				blbb_seed_img( 'blbb-charitable4.jpg', 'Financial counseling for Montgomery County families' ),
			),
		),
		blbb_seed_schedule(),
	);

	$s['our-approach'] = array(
		blbb_seed_hero( 'large', 'hero-our-approach.jpg', 'Working With Financial Advisors', 'Plan. Invest. Succeed.®', 'We are an independent firm who doesn’t use an outside party to select stocks or manage your investments. Our Plan. Invest. Succeed.® approach is informed by decades of experience and expertise. Our fiduciary standard and personalized service approach have resulted in generations of loyal, satisfied clients.', blbb_seed_link( 'contact', 'Schedule Today' ) ),
		array(
			'acf_fc_layout' => 'process_cards',
			'heading'       => 'Our Investment Process',
			'text'          => 'Through rigorous research, we select the right mix of asset classes to invest in. We can also decide how to adjust the asset class weightings for our clients.',
			'cards'         => array(
				array( 'title' => 'Ideate', 'text' => 'In-depth discovery, analysis and projections from well-respected economists and analysts.' ),
				array( 'title' => 'Gather Data', 'text' => 'We pull information from several sources to help determine the best investment mix for you.' ),
				array( 'title' => 'Evaluate', 'text' => 'Our committees meet weekly to review and evaluate a diverse offering of securities.' ),
				array( 'title' => 'Implement', 'text' => 'Now we implement a plan personalized to fit your needs and meet your goals.' ),
			),
		),
		array(
			'acf_fc_layout' => 'split_image',
			'image'         => blbb_seed_img( 'our-approach-img1.jpg' ),
			'inner_image'   => '',
			'image_side'    => 'right',
			'heading'       => 'Connecting You with Resources Beyond Financial Guidance',
			'text'          => 'Forming strong relationships has been our forte for the last 60 years. That includes working with local experts who can guide you in legal matters, accounting needs and range of other services. Each one is a trusted resource and we would be more than happy to connect you with them.',
			'button'        => blbb_seed_link( 'contact', 'Schedule Today' ),
		),
		blbb_seed_schedule( $schedule_long ),
	);

	$s['services'] = array(
		blbb_seed_hero( 'large', 'hero-services.jpg', 'Financial Advisor Services', 'We are at Your Service', 'We are an independent firm who doesn’t use an outside party to select stocks or manage your investments. Our Plan. Invest. Succeed.® approach is informed by decades of experience and expertise. Our fiduciary standard and personalized service approach have resulted in generations of loyal, satisfied clients.', blbb_seed_link( 'contact', 'Schedule Today' ) ),
		array(
			'acf_fc_layout' => 'service_cards',
			'cards'         => array(
				array( 'heading' => 'Individuals & Families', 'text' => 'Managing family wealth for generations.', 'button' => blbb_seed_link( 'individuals-families', 'Learn More' ) ),
				array( 'heading' => 'Business Services', 'text' => 'Helping business owners and companies realize their vision for success.', 'button' => blbb_seed_link( 'businesses', 'Learn More' ) ),
				array( 'heading' => 'Endowments & Non‑Profits', 'text' => 'Maximizing impact to help change lives.', 'button' => blbb_seed_link( 'endowments', 'Learn More' ) ),
			),
		),
		blbb_seed_schedule(),
	);

	$s['individuals-families'] = array(
		blbb_seed_hero( 'small', 'hero-individuals.jpg', 'Financial Advisor Services', "Services for\nIndividuals & Families" ),
		array( 'acf_fc_layout' => 'intro_media', 'image' => blbb_seed_img( 'individuals-img.jpg' ), 'heading' => 'Individuals & Families', 'text' => 'We understand that life is complex. BLBB helps you navigate family dynamics and make the major financial decisions that ensure you can provide for your family, as well as future generations.', 'button' => $intro_btn ),
		array(
			'acf_fc_layout' => 'tab_panels',
			'anchor'        => 'details',
			'heading'       => '',
			'text'          => '',
			'tabs'          => array(
				array( 'label' => 'Financial Planning', 'columns' => array(
					blbb_seed_col( '<p><b>Retirement Planning</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</p>' ),
					blbb_seed_col( '<p><b>Estate &amp; Legacy Planning</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>' ),
					blbb_seed_col( '<p><b>Education &amp; Family Goals</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>' ),
				) ),
				array( 'label' => 'Investment Management', 'columns' => array(
					blbb_seed_col( '<p><b>Personalized Portfolios</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.</p>' ),
					blbb_seed_col( '<p><b>Ongoing Monitoring</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod.</p>' ),
					blbb_seed_col( '<p><b>Tax-Aware Investing</b></p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed.</p>' ),
				) ),
				array( 'label' => 'Additional Resources', 'columns' => array(
					blbb_seed_col( blbb_seed_resource( 'Aging in Your Own Space', 'Are you thinking about aging in your own space? For those seeking to go down this path, we offer this complete checklist to help you prepare for your journey.', 'Download the checklist' ) ),
					blbb_seed_col( blbb_seed_resource( 'Life Organizer', 'Use this tool to organize personal information which your survivors can use to easily locate information, notify the appropriate individuals, and act in accordance with your wishes.', 'Download the Life Organizer' ) ),
					blbb_seed_col( blbb_seed_resource( 'Death of a Spouse or Loved One', 'Death of a spouse or life partner is a major, life altering event filled with great turmoil. Use this comprehensive checklist to help you organize and prioritize the recommended financial and administrative tasks.', 'Download the checklist' ) ),
				) ),
			),
		),
		blbb_seed_schedule(),
	);

	$s['businesses'] = array(
		blbb_seed_hero( 'small', 'hero-businesses.jpg', 'Financial Advisor Services', "Services for\nBusinesses" ),
		array( 'acf_fc_layout' => 'intro_media', 'image' => blbb_seed_img( 'businesses-img.jpg' ), 'heading' => 'Business Services', 'text' => 'Entrepreneurs and business owners need expert guidance through the highs and lows their organizations will face. Especially when it comes to maximizing opportunities or guiding business owners through a sale. BLBB services are geared toward helping you succeed.', 'button' => $intro_btn ),
		array(
			'acf_fc_layout' => 'tab_panels',
			'anchor'        => 'details',
			'heading'       => '',
			'text'          => '',
			'tabs'          => array(
				array( 'label' => 'Business Retirement Planning', 'columns' => array(
					blbb_seed_col( $plain( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.' ) ),
					blbb_seed_col( blbb_seed_checks( array( 'Plan design and provider selection', 'Investment menu selection and monitoring', 'Employee education and enrollment meetings', 'Fiduciary support and plan reviews' ) ) ),
				) ),
				array( 'label' => 'Entrepreneurial Advisory Services', 'columns' => array(
					blbb_seed_col( '<p>An entrepreneur’s business is often their single largest asset. BLBB provides knowledgeable counsel on how to maximize the value of that asset through a master financial plan. Our focus is on maximizing the success and value of the business and aligning its goals with an entrepreneur’s comprehensive personal financial plan.</p><p>We provide experienced, trusted, and knowledgeable counsel to business owners to maximize the success and value of their business by:</p>' ),
					blbb_seed_col( blbb_seed_checks( array(
						'Integrating your business into your personal financial plan',
						'Strategic planning for value creation, operational efficiency, risk management and succession planning',
						'Review and observations of tax, debt financing and capital structure efficiency and capacity, operational scalability and protection of Intellectual Property',
						'Board and Advisory Board management and support',
						'Cost-effective, implementable control systems to identify and mitigate risks',
						'Guidance on the sale or transitioning of your business (positioning, sale process, buyer mind-set and objectives)',
						'Observation and advice on ownership and leadership transitions',
						'Assessment of Buy-Sell Agreements',
						'Evaluation of major business investment opportunities',
						'We can do this through working with your existing network of professionals.',
					) ) ),
				) ),
			),
		),
		blbb_seed_schedule( $schedule_long ),
	);

	$s['endowments'] = array(
		blbb_seed_hero( 'small', 'hero-endowments.jpg', 'Financial Advisor Services', "Services for Endowments\n& Nonprofits" ),
		array( 'acf_fc_layout' => 'intro_media', 'image' => blbb_seed_img( 'endowments-img.jpg' ), 'heading' => 'Endowments & NonProfits', 'text' => 'As a firm, we are civic-minded, and many of our financial advisors play significant roles at non-profits in the Philadelphia metro area and beyond. Our team fully understands the financial challenges local nonprofits need to address.', 'button' => $intro_btn ),
		array(
			'acf_fc_layout' => 'tab_panels',
			'anchor'        => 'details',
			'heading'       => '',
			'text'          => '',
			'tabs'          => array(
				array( 'label' => 'Nonprofit Services', 'columns' => array(
					blbb_seed_col( blbb_seed_checks( array( 'Develop custom asset allocation parameters', 'Investment Policy Statement draft, review and/or update', 'Build, manage, and maintain investment portfolios', 'Sensitive to your organization’s mission and will manage country, sector, industry, and security exposures accordingly', 'Participate in board of directors and investment committee meetings' ) ) ),
					blbb_seed_col( blbb_seed_checks( array( 'Provide training to your board on governance, investment management, and fiduciary responsibilities', 'Detailed account reporting', 'Advice on best use of assets when your organization has multiple accounts targeted at different needs (e.g., operating and reserve accounts)' ) ) ),
				) ),
			),
		),
		blbb_seed_schedule(),
	);

	$loi1 = 'If you meet the above criteria and wish to submit a request for funding for an Education and Leadership Impact Grant, your next step is to submit a Letter of Inquiry (LOI) through our online system. On a monthly basis, BLBB Charitable will review each LOI and communicate whether your organization will be invited to submit a full application. Please do not send any additional materials unless requested to do so.';
	$loi2 = 'If you are a current or recent grantee of BLBB Charitable, before submitting an LOI, you may also contact the foundation to schedule a discussion regarding submission of a future request for funding for an Education and Leadership Impact Grant. Due to our multi-year commitments to several organizations, BLBB Charitable will consider a limited number of new grantees in 2024.';
	$logos = array(
		blbb_seed_img( 'community-partnership.jpg', 'Community Partnership School' ),
		blbb_seed_img( 'williamson.jpg', 'Williamson College of the Trades' ),
		blbb_seed_img( 'horizons.jpg', 'Horizons at Springside Chestnut Hill Academy' ),
		blbb_seed_img( 'achieve.jpg', 'ACHIEVEability' ),
	);

	$s['charitable'] = array(
		blbb_seed_hero( 'large', 'hero-charitable.jpg', 'BLBB Charitable', 'Investing in Sound Nonprofit Strategies to Create Stronger, Thriving Communities', '', null, true ),
		array( 'acf_fc_layout' => 'intro_text', 'anchor' => '', 'heading' => 'Strengthening Our Community', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.' ),
		array(
			'acf_fc_layout' => 'photo_band',
			'anchor'        => 'mission',
			'image'         => blbb_seed_img( 'charitable-section.jpg' ),
			'layout'        => 'left',
			'heading'       => 'Our Mission',
			'text'          => '<p>BLBB Charitable supports initiatives that help people discover their true and full potential through education and leadership opportunities. In keeping with the legacy of its founders, BLBB Charitable makes more than donations—it makes investments in nonprofit organizations whose creative approach and sound strategies yield meaningful and measurable outcomes for the people they serve. Learn more about how BLBB Charitable accomplishes this mission.</p>',
			'buttons'       => array(),
		),
		array(
			'acf_fc_layout' => 'tab_panels',
			'anchor'        => 'grants',
			'heading'       => 'Our Grants',
			'text'          => 'BLBB Charitable supports nonprofit organizations that have filed at least one 990 with the IRS as a 501(c)3 exempt organization (and are current with IRS filings) and that fall within one of its Grant Programs and Geographic Priorities.',
			'tabs'          => array(
				array( 'label' => 'Applying', 'columns' => array( blbb_seed_col( $plain( $loi1 ) ), blbb_seed_col( $plain( $loi2 ) ) ) ),
				array( 'label' => 'Geographic Priorities', 'columns' => array(
					blbb_seed_col( $plain( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.' ) ),
					blbb_seed_col( $plain( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut.' ) ),
				) ),
				array( 'label' => 'Grant Programs', 'columns' => array(
					blbb_seed_col( $plain( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.' ) ),
					blbb_seed_col( $plain( $loi2 ) ),
				) ),
				array( 'label' => 'Grant Deadlines', 'columns' => array(
					blbb_seed_col( $plain( $loi1 ) ),
					blbb_seed_col( $plain( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad.' ) ),
				) ),
			),
		),
		blbb_seed_loi( false ),
		array(
			'acf_fc_layout' => 'partners',
			'heading'       => 'Our Partnerships',
			'text'          => 'BLBB Charitable proudly supports numerous nonprofits through impact grants, as well as through employee matching/volunteer incentive grants leveraging the philanthropic giving of employees of BLBB. BLBB Charitable also brings their grant partners together to leverage their distinct talents. Examples of recent impact grantees include:',
			'tabs'          => array(
				array( 'label' => 'Education', 'logos' => $logos ),
				array( 'label' => 'Community', 'logos' => $logos ),
				array( 'label' => 'Health', 'logos' => $logos ),
				array( 'label' => 'Business', 'logos' => $logos ),
			),
		),
		blbb_seed_stories(),
	);

	$s['charitable-about'] = array(
		blbb_seed_hero( 'small', 'hero-charitable-about.jpg', 'BLBB Charitable', 'About BLBB Charitable', '', null, true ),
		array(
			'acf_fc_layout' => 'history',
			'image'         => blbb_seed_img( 'charitable-ourhistory.jpg' ),
			'heading'       => 'Our History',
			'text'          => 'In 2010, BLB&B Advisors, LLC founder, Franklin A. Burke and his wife Elizabeth, established the Cedarcrest Charitable Foundation. Now known as BLBB Charitable, it was a natural outgrowth of their ongoing focus on serving the community. From the beginning, the Foundation reflected the Burke’s lifelong commitment to improving the lives of others and supporting BLBB employees’ community efforts.',
			'text_2'        => 'Frank’s BLBB partners joined him on the Board of Directors. When Frank passed away in 2018, the Directors expanded the Foundation’s grants and employee giving/volunteerism programs. The Board is blessed to have Frank’s family involved through a Family Council. Today, BLBB Charitable carries on the Burke’s – and BLBB’s – legacy: when given the skills and opportunities, people are more capable than they think to push themselves forward and succeed.',
		),
		array(
			'acf_fc_layout' => 'team',
			'anchor'        => 'team',
			'columns'       => '4',
			'heading'       => 'Meet Your Team',
			'text'          => '',
			'tabs'          => array(
				array( 'label' => 'Charitable Team', 'group' => $GLOBALS['blbb_seed_groups']['charitable-team'], 'anchor' => 'charitable-team' ),
				array( 'label' => 'Board of Directors', 'group' => $GLOBALS['blbb_seed_groups']['board'], 'anchor' => 'board' ),
			),
		),
		blbb_seed_loi(),
	);

	$report = function ( $year ) {
		$img = blbb_seed_img( 'annual-reports.jpg' );
		$src = $img ? wp_get_attachment_image_url( $img, 'large' ) : '';
		return '<h2 style="text-align:center">' . $year . '</h2>' . ( $src ? '<p><img src="' . esc_url( $src ) . '" alt="' . $year . ' Annual Report preview" style="width:100%"></p>' : '' ) . '<p style="text-align:center"><a href="#" class="custom-button-2 uk-text-uppercase">Download the ' . $year . ' Report (PDF)</a></p>';
	};
	$s['charitable-impact'] = array(
		blbb_seed_hero( 'small', 'hero-charitable-impact.jpg', 'BLBB Charitable', 'Impact', '', null, true ),
		array( 'acf_fc_layout' => 'history', 'image' => blbb_seed_img( 'graph.png' ), 'heading' => 'Our Impact', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.', 'text_2' => '' ),
		array( 'acf_fc_layout' => 'intro_text', 'anchor' => 'reports', 'heading' => 'Annual Reports', 'text' => 'Each year BLBB Charitable publishes a report on the grants it made and the organizations it supported. Choose a year to view the report.' ),
		array(
			'acf_fc_layout' => 'tab_panels',
			'anchor'        => '',
			'heading'       => '',
			'text'          => '',
			'tabs'          => array(
				array( 'label' => '2024 Annual Report', 'columns' => array( blbb_seed_col( $report( 2024 ) ) ) ),
				array( 'label' => '2023 Annual Report', 'columns' => array( blbb_seed_col( $report( 2023 ) ) ) ),
				array( 'label' => '2022 Annual Report', 'columns' => array( blbb_seed_col( $report( 2022 ) ) ) ),
			),
		),
		blbb_seed_loi(),
	);

	$s['charitable-news'] = array(
		blbb_seed_hero( 'small', 'hero-charitable-news.jpg', 'BLBB Charitable', 'News', '', null, true ),
		array( 'acf_fc_layout' => 'news_list', 'source' => 'charitable', 'count' => 12, 'heading' => 'See What We’re Up To' ),
		blbb_seed_loi(),
	);

	$s['news'] = array(
		array( 'acf_fc_layout' => 'featured_post', 'source' => 'blbb', 'eyebrow' => 'BLBB News' ),
		array( 'acf_fc_layout' => 'news_list', 'source' => 'blbb', 'count' => 12, 'heading' => 'See What We’re Up To' ),
		blbb_seed_schedule(),
	);

	$s['contact'] = array(
		array( 'acf_fc_layout' => 'contact_form', 'eyebrow' => 'Contact BLBB', 'heading' => 'Get in touch with BLBB', 'text' => 'Start a conversation and find out how BLBB can help you. Send us a note and a member of our team will be in touch.' ),
		array( 'acf_fc_layout' => 'location', 'map_image' => blbb_seed_img( 'location-placeholder.jpg', 'Map showing the BLBB Advisors office in Montgomeryville, PA' ), 'heading' => 'Visit Our Office' ),
	);

	$s['client-portal'] = array(
		array(
			'acf_fc_layout'      => 'portal',
			'eyebrow'            => 'BLBB Client Portal',
			'heading'            => 'Access Your Account',
			'text'               => 'Use this portal for up to date information on your managed accounts including holdings, transactions, year to date tax information, performance, our secure document vault, and contact information.',
			'apps'               => array(
				array( 'icon' => 'apple', 'link' => array( 'url' => '#', 'title' => 'Download for iPhone', 'target' => '_blank' ) ),
				array( 'icon' => 'android', 'link' => array( 'url' => '#', 'title' => 'Download for Android', 'target' => '_blank' ) ),
			),
			'login_heading'      => 'Client Portal Login',
			'login_action'       => '',
			'forgot_url'         => '',
			'custodians_heading' => 'Custodian Portals',
			'custodians_text'    => 'Use these portals to control the electronic paperless delivery preferences for custodian monthly statements, trade confirmations, proxies, annual reports, and other documents sent by your custodian.',
			'custodians'         => array(
				array( 'name' => 'Trade-PMR', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed.', 'url' => '' ),
				array( 'name' => 'Pershing', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed.', 'url' => '' ),
				array( 'name' => 'Fidelity', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed.', 'url' => '' ),
			),
		),
		blbb_seed_schedule(),
	);

	return $s;
}

/* ----------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------- */

function blbb_seed_menus() {
	$report = array();
	$main   = array(
		array( 'about', 'Who We Are', array(
			array( 'about#team', 'Our Team' ),
			array( 'about#team-advisors', 'Financial Advisors' ),
			array( 'about#team-planners', 'Financial Planners' ),
		) ),
		array( 'our-approach', 'Our Approach' ),
		array( 'services', 'Services', array(
			array( 'individuals-families', 'Individuals & Families' ),
			array( 'businesses', 'Businesses & Corps.' ),
			array( 'endowments', 'Endowments & Nonprofits' ),
		) ),
		array( 'charitable', 'Charitable', array(
			array( 'charitable-about', 'About' ),
			array( 'charitable-news', 'News' ),
			array( 'charitable-impact', 'Impact' ),
			array( 'charitable#grants', 'Grants' ),
		) ),
		array( 'news', 'News' ),
		array( 'contact', 'Contact' ),
		array( 'client-portal', 'Client Portal' ),
	);
	$footer = array(
		array( '#', 'Who We Are', array( array( 'about', 'About BLBB' ), array( 'about#team', 'Our Team' ), array( 'our-approach', 'Our Approach' ), array( 'about#careers', 'Careers' ) ) ),
		array( '#', 'Services', array( array( 'services', 'All Services' ), array( 'individuals-families', 'Individuals & Families' ), array( 'businesses', 'Businesses & Corps.' ), array( 'endowments', 'Endowments & Nonprofits' ) ) ),
		array( '#', 'Charitable', array( array( 'charitable', 'BLBB Charitable' ), array( 'charitable-about', 'About' ), array( 'charitable-impact', 'Impact' ), array( 'charitable#grants', 'Grants' ) ) ),
		array( '#', 'Resources', array( array( 'news', 'News' ), array( 'money-notes', 'Money Notes' ), array( 'client-portal', 'Client Portal' ), array( 'contact', 'Contact Us' ) ) ),
	);
	$report[] = blbb_seed_menu( 'Main Menu', 'primary', $main );
	$report[] = blbb_seed_menu( 'Footer Columns', 'footer', $footer );
	return array_filter( $report );
}

function blbb_seed_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( wp_get_nav_menu_object( $name ) ) {
		if ( empty( $locations[ $location ] ) ) {
			$locations[ $location ] = wp_get_nav_menu_object( $name )->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		return '';
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return '';
	}
	foreach ( $items as $item ) {
		blbb_seed_menu_item( $menu_id, $item, 0 );
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return sprintf( 'Built the "%s" menu.', $name );
}

function blbb_seed_menu_item( $menu_id, $item, $parent ) {
	list( $target, $title ) = $item;
	$pages = $GLOBALS['blbb_seed_pages'];
	$args  = array(
		'menu-item-title'     => $title,
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent,
	);
	if ( 'money-notes' === $target ) {
		$term = get_term_by( 'slug', 'money-notes', 'category' );
		$args += $term ? array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $term->term_id ) : array( 'menu-item-type' => 'custom', 'menu-item-url' => '#' );
	} elseif ( false === strpos( $target, '#' ) && ! empty( $pages[ $target ] ) ) {
		$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $target ] );
	} else {
		$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => '#' === $target ? '#' : blbb_seed_url( $target ) );
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	if ( ! is_wp_error( $id ) && ! empty( $item[2] ) ) {
		foreach ( $item[2] as $child ) {
			blbb_seed_menu_item( $menu_id, $child, $id );
		}
	}
}
