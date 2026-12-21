<?php
/**
 * Team Members: one entry per person, sorted into Team Groups (Financial Advisors, Planners,
 * Client Services, Charitable Team, Board of Directors). A person can be in several groups.
 * The Team section on a page shows one tab per group.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'team', array(
		'labels'             => array(
			'name'               => __( 'Team Members', 'blbb' ),
			'singular_name'      => __( 'Team Member', 'blbb' ),
			'add_new_item'       => __( 'Add Team Member', 'blbb' ),
			'edit_item'          => __( 'Edit Team Member', 'blbb' ),
			'new_item'           => __( 'New Team Member', 'blbb' ),
			'search_items'       => __( 'Search Team Members', 'blbb' ),
			'not_found'          => __( 'No team members found.', 'blbb' ),
			'menu_name'          => __( 'Team', 'blbb' ),
			'featured_image'     => __( 'Photo', 'blbb' ),
			'set_featured_image' => __( 'Set photo', 'blbb' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_position'      => 21,
		'menu_icon'          => 'dashicons-groups',
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
	) );

	register_taxonomy( 'team_group', 'team', array(
		'labels'            => array(
			'name'          => __( 'Team Groups', 'blbb' ),
			'singular_name' => __( 'Team Group', 'blbb' ),
			'add_new_item'  => __( 'Add Team Group', 'blbb' ),
			'edit_item'     => __( 'Edit Team Group', 'blbb' ),
			'menu_name'     => __( 'Groups', 'blbb' ),
		),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
	) );
} );

add_filter( 'enter_title_here', function ( $title, $post ) {
	return 'team' === $post->post_type ? __( 'Full name, with credentials', 'blbb' ) : $title;
}, 10, 2 );

// Team list in the admin: photo and job title columns, sorted like the site (by Order, then name).
add_filter( 'manage_team_posts_columns', function ( $cols ) {
	$out = array();
	foreach ( $cols as $key => $label ) {
		if ( 'title' === $key ) {
			$out['blbb_photo'] = __( 'Photo', 'blbb' );
		}
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['blbb_role'] = __( 'Job title', 'blbb' );
		}
	}
	unset( $out['date'] );
	return $out;
} );

add_action( 'manage_team_posts_custom_column', function ( $col, $post_id ) {
	if ( 'blbb_photo' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:4px;object-fit:cover;width:48px;height:48px;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( 'blbb_role' === $col ) {
		echo esc_html( (string) get_post_meta( $post_id, 'job_title', true ) );
	}
}, 10, 2 );

add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() && $query->is_main_query() && 'team' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/** Team members in a group, in Order then name. */
function blbb_team_members( $term_id ) {
	if ( ! $term_id ) {
		return array();
	}
	return get_posts( array(
		'post_type'      => 'team',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'tax_query'      => array( array( 'taxonomy' => 'team_group', 'terms' => (int) $term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
}
