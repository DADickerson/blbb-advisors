<?php
/**
 * Footer: contact details (Site Settings → Contact), link columns (Footer Columns menu)
 * and the disclosure (Site Settings → Footer).
 */

defined( 'ABSPATH' ) || exit;

$blbb_phone    = blbb_opt( 'phone', '215-634-9100' );
$blbb_email    = blbb_opt( 'email', 'email@blbb.com' );
$blbb_linkedin = blbb_opt( 'linkedin' );
$blbb_logo     = blbb_opt( 'footer_logo' );
$blbb_columns  = blbb_menu_tree( 'footer' );
?>
</main>

<footer class="site-footer uk-section uk-section-large">
	<div class="uk-container">
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-1-4@m uk-text-center uk-text-left@m footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					echo $blbb_logo
						? blbb_img( $blbb_logo, array( 'class' => 'footer-logo', 'alt' => get_bloginfo( 'name' ) ) ) // phpcs:ignore WordPress.Security.EscapeOutput
						: '<img src="' . esc_url( blbb_asset( 'images/blbb-footer.png' ) ) . '" class="footer-logo" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" loading="lazy">';
					?>
				</a>
				<p class="footer-contact">
					<?php echo nl2br( esc_html( blbb_address() ), false ); ?><br>
					<?php if ( $blbb_phone ) : ?><a href="<?php echo esc_attr( blbb_phone_href( $blbb_phone ) ); ?>"><?php echo esc_html( $blbb_phone ); ?></a><br><?php endif; ?>
					<?php if ( $blbb_email ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $blbb_email ) ); ?>"><?php echo esc_html( antispambot( $blbb_email ) ); ?></a><?php endif; ?>
				</p>
				<?php if ( $blbb_linkedin ) : ?>
					<a href="<?php echo esc_url( $blbb_linkedin ); ?>" class="footer-social" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( '%s on LinkedIn', 'blbb' ), get_bloginfo( 'name' ) ) ); ?>"><img src="<?php echo esc_url( blbb_asset( 'images/linkedin-footer.png' ) ); ?>" alt="" loading="lazy"></a>
				<?php endif; ?>
			</div>
			<?php if ( $blbb_columns ) : ?>
				<div class="uk-width-expand@m">
					<nav class="uk-child-width-1-2 uk-child-width-1-4@m uk-grid-medium footer-columns" aria-label="<?php esc_attr_e( 'Footer', 'blbb' ); ?>" uk-grid>
						<?php foreach ( $blbb_columns as $blbb_col ) : ?>
							<div>
								<div class="footer-heading"><?php echo esc_html( $blbb_col->title ); ?></div>
								<ul>
									<?php foreach ( $blbb_col->children as $blbb_link ) : ?>
										<li><?php echo blbb_menu_link( $blbb_link ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					</nav>
				</div>
			<?php endif; ?>
		</div>
		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . blbb_opt( 'copyright_name', get_bloginfo( 'name' ) ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'blbb' ); ?></p>
			<?php if ( blbb_opt( 'disclosure' ) ) : ?>
				<p class="footer-disclosure"><?php echo esc_html( blbb_opt( 'disclosure' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
