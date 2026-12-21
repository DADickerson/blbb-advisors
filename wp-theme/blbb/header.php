<?php
/**
 * Header: search, logo, main menu (dropdowns from Appearance → Menus) and the mobile menu.
 */

defined( 'ABSPATH' ) || exit;

$blbb_menu = blbb_menu_tree( 'primary' );
$blbb_logo = blbb_opt( 'logo' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link uk-hidden-visually" href="#main"><?php esc_html_e( 'Skip to content', 'blbb' ); ?></a>

<div class="header uk-section">
	<div class="uk-container">
		<div class="uk-child-width-auto@s uk-flex-middle header-row" uk-grid>
			<div class="uk-width-auto icon-logo">
				<a href="#site-search" uk-toggle aria-label="<?php esc_attr_e( 'Search the site', 'blbb' ); ?>"><span uk-icon="icon: search; ratio: 1.5"></span></a>
			</div>
			<div class="uk-width-auto">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					echo $blbb_logo
						? blbb_img( $blbb_logo, array( 'class' => 'logo', 'alt' => get_bloginfo( 'name' ), 'loading' => false ) ) // phpcs:ignore WordPress.Security.EscapeOutput
						: '<img src="' . esc_url( blbb_asset( 'images/blbb-logo.png' ) ) . '" class="logo" alt="' . esc_attr( get_bloginfo( 'name' ) . ' - ' . get_bloginfo( 'description' ) ) . '">';
					?>
				</a>
			</div>
			<div class="nav-width">
				<?php if ( $blbb_menu ) : ?>
					<nav class="uk-navbar-container uk-navbar-transparent uk-visible@m uk-visible-tablet" aria-label="<?php esc_attr_e( 'Main', 'blbb' ); ?>" uk-navbar>
						<div class="uk-navbar-left">
							<ul class="uk-navbar-nav uk-text-light header-menu">
								<?php foreach ( $blbb_menu as $blbb_item ) : ?>
									<?php if ( $blbb_item->children ) : ?>
										<li class="dropdown">
											<?php echo blbb_menu_link( $blbb_item, 'dropbtn' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
											<div class="dropdown-content uk-text-center">
												<?php foreach ( $blbb_item->children as $blbb_child ) : ?>
													<?php echo blbb_menu_link( $blbb_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
												<?php endforeach; ?>
											</div>
										</li>
									<?php else : ?>
										<li><?php echo blbb_menu_link( $blbb_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						</div>
					</nav>
				<?php endif; ?>
				<a href="#offcanvas-nav-primary" class="uk-hidden@m uk-hidden-tablet uk-text-contrast ham-align-right ham-logo" aria-label="<?php esc_attr_e( 'Open menu', 'blbb' ); ?>" uk-icon="icon: menu; ratio: 3" uk-toggle></a>
			</div>
		</div>
	</div>
</div>

<div id="offcanvas-nav-primary" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="<?php esc_attr_e( 'Close menu', 'blbb' ); ?>"></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="offcanvas-logo"><img src="<?php echo esc_url( $blbb_logo ? blbb_img_url( $blbb_logo ) : blbb_asset( 'images/blbb-logo.png' ) ); ?>" class="logo" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a>
		<ul class="uk-nav uk-nav-default">
			<?php foreach ( $blbb_menu as $blbb_item ) : ?>
				<li><?php echo blbb_menu_link( $blbb_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $blbb_item->children ) : ?>
						<ul class="sub-menu">
							<?php foreach ( $blbb_item->children as $blbb_child ) : ?>
								<li><?php echo blbb_menu_link( $blbb_child ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>

<div id="site-search" class="uk-modal-full site-search" uk-modal>
	<div class="uk-modal-dialog uk-flex uk-flex-center uk-flex-middle" uk-height-viewport>
		<button class="uk-modal-close-full" type="button" uk-close aria-label="<?php esc_attr_e( 'Close search', 'blbb' ); ?>"></button>
		<div class="uk-width-3-4@m uk-width-1-1 uk-padding">
			<form class="site-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="site-search-input" class="site-search-label"><?php esc_html_e( 'Search BLBB', 'blbb' ); ?></label>
				<input id="site-search-input" class="uk-input" type="search" name="s" placeholder="<?php esc_attr_e( 'What are you looking for?', 'blbb' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			</form>
		</div>
	</div>
</div>

<main id="main">
