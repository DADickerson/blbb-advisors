<?php
/**
 * Map image and office details (phone, email, address, hours from Site Settings → Contact).
 */

defined( 'ABSPATH' ) || exit;

$blbb_phone = blbb_opt( 'phone', '215-634-9100' );
$blbb_email = blbb_opt( 'email', 'email@blbb.com' );
$blbb_hours = blbb_opt( 'hours' );
?>
<div class="location-block">
	<div class="uk-grid-collapse uk-flex-middle" uk-grid>
		<div class="uk-width-1-2@m">
			<a href="<?php echo esc_url( blbb_map_url() ); ?>" target="_blank" rel="noopener" class="location-map" aria-label="<?php esc_attr_e( 'Open the office location in Google Maps', 'blbb' ); ?>">
				<?php echo blbb_img( get_sub_field( 'map_image' ), array( 'alt' => '' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
		</div>
		<div class="uk-width-expand@m">
			<div class="location-info">
				<h2><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<ul class="location-list">
					<?php if ( $blbb_phone ) : ?><li><span uk-icon="icon: receiver"></span><a href="<?php echo esc_attr( blbb_phone_href( $blbb_phone ) ); ?>"><?php echo esc_html( $blbb_phone ); ?></a></li><?php endif; ?>
					<?php if ( $blbb_email ) : ?><li><span uk-icon="icon: mail"></span><a href="mailto:<?php echo esc_attr( antispambot( $blbb_email ) ); ?>"><?php echo esc_html( antispambot( $blbb_email ) ); ?></a></li><?php endif; ?>
					<li><span uk-icon="icon: location"></span><span><?php echo nl2br( esc_html( blbb_address() ), false ); ?></span></li>
					<?php if ( $blbb_hours ) : ?><li><span uk-icon="icon: clock"></span><span><?php echo esc_html( $blbb_hours ); ?></span></li><?php endif; ?>
				</ul>
				<?php blbb_plus_button( array( 'url' => blbb_map_url( true ), 'title' => __( 'Get Directions', 'blbb' ), 'target' => '_blank' ), 'dark' ); ?>
			</div>
		</div>
	</div>
</div>
