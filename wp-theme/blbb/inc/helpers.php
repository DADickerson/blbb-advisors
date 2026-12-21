<?php
/**
 * Output helpers shared by the templates.
 */

defined( 'ABSPATH' ) || exit;

function blbb_acf_active() {
	return function_exists( 'get_field' );
}

/** Value from Site Settings (ACF options page), or $default when empty. */
function blbb_opt( $name, $default = '' ) {
	if ( ! blbb_acf_active() ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || false === $value || '' === $value || array() === $value ) ? $default : $value;
}

function blbb_asset( $path ) {
	return BLBB_URI . '/assets/' . ltrim( $path, '/' );
}

/** Attachment ID from an ACF image array or an ID. */
function blbb_img_id( $image ) {
	if ( is_array( $image ) ) {
		return (int) ( isset( $image['ID'] ) ? $image['ID'] : ( isset( $image['id'] ) ? $image['id'] : 0 ) );
	}
	return (int) $image;
}

/** <img> for an attachment. Lazy by default; pass 'loading' => false above the fold. */
function blbb_img( $image, $attrs = array(), $size = 'full' ) {
	$id = blbb_img_id( $image );
	if ( ! $id ) {
		return '';
	}
	$attrs = array_merge( array( 'loading' => 'lazy' ), $attrs );
	$html  = wp_get_attachment_image( $id, $size, false, $attrs );
	if ( $html ) {
		return $html;
	}
	$url = wp_get_attachment_url( $id );
	if ( ! $url ) {
		return '';
	}
	if ( ! isset( $attrs['alt'] ) ) {
		$attrs['alt'] = get_post_meta( $id, '_wp_attachment_image_alt', true );
	}
	$out = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attrs as $key => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}
		$out .= ' ' . esc_attr( $key ) . ( '' === $value ? '' : '="' . esc_attr( $value ) . '"' );
	}
	return $out . '>';
}

function blbb_img_url( $image, $size = 'full' ) {
	$id = blbb_img_id( $image );
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** Inline background-image declaration for an image ('' when none). */
function blbb_bg( $image, $size = 'full' ) {
	$url = blbb_img_url( $image, $size );
	return $url ? 'background-image:url(\'' . esc_url( $url ) . '\');' : '';
}

/** Anchor for an ACF link array. */
function blbb_link( $link, $class = '', $default_title = '' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$title  = ! empty( $link['title'] ) ? $link['title'] : ( $default_title ? $default_title : __( 'Learn More', 'blbb' ) );
	$target = ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
	$scroll = ( 0 === strpos( $link['url'], '#' ) ) ? ' uk-scroll' : '';
	return sprintf( '<a href="%s"%s%s%s>%s</a>', esc_url( $link['url'] ), $class ? ' class="' . esc_attr( $class ) . '"' : '', $target, $scroll, esc_html( $title ) );
}

/**
 * The BLBB button with its three plus marks. $tone 'light' = white button for photos and
 * blue bands, 'dark' = blue outline button for light backgrounds.
 */
function blbb_plus_button( $link, $tone = 'light', $wrap_class = '' ) {
	if ( empty( $link['url'] ) ) {
		return;
	}
	$light = 'light' === $tone;
	$a     = blbb_link( $link, ( $light ? 'custom-button' : 'custom-button-2' ) . ' uk-text-uppercase uk-margin-small-right uk-margin-small-bottom' );
	$icon  = blbb_asset( $light ? 'images/plus-single.png' : 'images/plus-single-secondary.png' );
	echo '<div class="button-wrapper uk-flex uk-flex-wrap uk-flex-middle' . ( $wrap_class ? ' ' . esc_attr( $wrap_class ) : '' ) . '">';
	echo $a; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in blbb_link().
	for ( $i = 0; $i < 3; $i++ ) {
		printf( '<img src="%s" alt="" class="%s" aria-hidden="true">', esc_url( $icon ), $light ? 'button-icon' : 'button-icon-2' );
	}
	echo '</div>';
}

/** Heading text: Enter for a line break; <em>, <strong>, <sup> and ® are kept. */
function blbb_heading( $text ) {
	$text = str_replace( '®', '<span class="symbol">®</span>', trim( (string) $text ) );
	return wp_kses( nl2br( $text, false ), array(
		'em'     => array(),
		'br'     => array(),
		'strong' => array(),
		'sup'    => array(),
		'span'   => array( 'class' => array() ),
	) );
}

/** Non-empty trimmed lines of a textarea value. */
function blbb_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

function blbb_anchor_attr( $anchor ) {
	$anchor = sanitize_title( (string) $anchor );
	return $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
}

function blbb_page_link( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function blbb_contact_url( $subject = '' ) {
	$url = blbb_page_link( 'contact' );
	return $subject ? add_query_arg( 'subject', $subject, $url ) : $url;
}

function blbb_phone_href( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

function blbb_address() {
	return (string) blbb_opt( 'address', "103 Montgomery Ave,\nMontgomeryville, PA 18936" );
}

function blbb_map_url( $directions = false ) {
	$address = rawurlencode( preg_replace( '/\s+/', ' ', str_replace( ',', ' ', blbb_address() ) ) );
	return $directions
		? 'https://www.google.com/maps/dir/?api=1&destination=' . $address
		: 'https://www.google.com/maps/search/?api=1&query=' . $address;
}

/* ----------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------- */

/** Top-level items of a menu location with ->children and ->is_current / ->is_ancestor set. */
function blbb_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	$current = (int) get_queried_object_id();
	// Articles belong to the News page (Charitable articles to Charitable News).
	if ( is_singular( 'post' ) || is_category() ) {
		$news    = get_page_by_path( blbb_is_charitable_post() ? 'charitable/news' : 'news' );
		$current = $news ? (int) $news->ID : $current;
	}
	$tree = array();
	foreach ( $items as $item ) {
		// Only real pages count as "current", so anchor links (/about/#team) don't all light up.
		$item->is_current  = 'post_type' === $item->type && $current && (int) $item->object_id === $current && false === strpos( $item->url, '#' );
		$item->is_ancestor = false;
		$item->children    = array();
		if ( ! $item->menu_item_parent ) {
			$tree[ $item->ID ] = $item;
		}
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $tree[ $item->menu_item_parent ] ) ) {
			$tree[ $item->menu_item_parent ]->children[] = $item;
			if ( $item->is_current ) {
				$tree[ $item->menu_item_parent ]->is_ancestor = true;
			}
		}
	}
	if ( is_page() && $current ) {
		$parents = get_post_ancestors( $current );
		foreach ( $tree as $item ) {
			if ( 'post_type' === $item->type && in_array( (int) $item->object_id, $parents, true ) ) {
				$item->is_ancestor = true;
			}
		}
	}
	return $tree;
}

function blbb_menu_link( $item, $class = '' ) {
	$classes = trim( $class . ( ( $item->is_current || $item->is_ancestor ) ? ' is-current' : '' ) );
	$target  = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
	return sprintf(
		'<a href="%s"%s%s%s>%s</a>',
		esc_url( $item->url ),
		$classes ? ' class="' . esc_attr( $classes ) . '"' : '',
		$target,
		$item->is_current ? ' aria-current="page"' : '',
		esc_html( $item->title )
	);
}

/* ----------------------------------------------------------------------
 * Sections
 * ---------------------------------------------------------------------- */

/** Renders the page's flexible-content sections. Returns false when there are none. */
function blbb_render_sections( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! blbb_acf_active() || ! have_rows( 'sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/* ----------------------------------------------------------------------
 * News: BLBB News and BLBB Charitable share the Posts screen. Charitable articles go in
 * the "Charitable" category (or one of its sub-categories); everything else is BLBB News.
 * ---------------------------------------------------------------------- */

function blbb_charitable_cat_id() {
	static $id = null;
	if ( null === $id ) {
		$term = get_term_by( 'slug', 'charitable', 'category' );
		$id   = $term ? (int) $term->term_id : 0;
	}
	return $id;
}

/** IDs of the Charitable category and its sub-categories. */
function blbb_charitable_cat_ids() {
	$root = blbb_charitable_cat_id();
	if ( ! $root ) {
		return array();
	}
	return array_merge( array( $root ), array_map( 'intval', get_term_children( $root, 'category' ) ) );
}

function blbb_is_charitable_post( $post_id = null ) {
	$ids = blbb_charitable_cat_ids();
	if ( ! $ids || ! is_singular( 'post' ) && ! $post_id ) {
		return false;
	}
	return has_category( $ids, $post_id ? $post_id : get_queried_object_id() );
}

/** Query args for a news source: 'blbb' or 'charitable'. */
function blbb_news_args( $source, $count = 12, $extra = array() ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$ids = blbb_charitable_cat_ids();
	if ( $ids ) {
		$args[ 'charitable' === $source ? 'category__in' : 'category__not_in' ] = $ids;
	} elseif ( 'charitable' === $source ) {
		$args['post__in'] = array( 0 ); // no Charitable category yet: nothing to show
	}
	return array_merge( $args, $extra );
}

/** Filter categories for a news source (top level for BLBB News, sub-categories for Charitable). */
function blbb_news_categories( $source ) {
	$root = blbb_charitable_cat_id();
	$args = array( 'hide_empty' => true, 'orderby' => 'name' );
	if ( 'charitable' === $source ) {
		if ( ! $root ) {
			return array();
		}
		$args['parent'] = $root;
	} else {
		$args['parent']  = 0;
		$args['exclude'] = array_filter( array( $root, (int) get_option( 'default_category' ) ) );
	}
	return get_categories( $args );
}

/**
 * The category shown on an article: the most specific one that isn't Charitable or Uncategorized
 * (an article in "Additional Resources" and its sub-category "Money Notes" shows "Money Notes").
 */
function blbb_post_category( $post_id = null ) {
	$root = blbb_charitable_cat_id();
	$best = null;
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( 'uncategorized' === $cat->slug || (int) $cat->term_id === $root ) {
			continue;
		}
		if ( ! $best || ( $cat->parent && ! $best->parent ) ) {
			$best = $cat;
		}
	}
	return $best;
}

/** The newest sticky article of a source, else its newest article. */
function blbb_featured_post_id( $source = 'blbb' ) {
	$sticky = get_option( 'sticky_posts' );
	if ( $sticky ) {
		$ids = get_posts( blbb_news_args( $source, 1, array( 'post__in' => $sticky, 'fields' => 'ids' ) ) );
		if ( $ids ) {
			return (int) $ids[0];
		}
	}
	$ids = get_posts( blbb_news_args( $source, 1, array( 'fields' => 'ids' ) ) );
	return $ids ? (int) $ids[0] : 0;
}

/** Article photo: featured image, else the theme's placeholder. */
function blbb_post_image_url( $post_id, $size = 'large' ) {
	$url = get_the_post_thumbnail_url( $post_id, $size );
	return $url ? $url : blbb_asset( 'images/hero-news.jpg' );
}

/** Money Notes articles get the newsletter masthead. */
function blbb_is_money_notes( $post_id = null ) {
	return has_category( 'money-notes', $post_id );
}
