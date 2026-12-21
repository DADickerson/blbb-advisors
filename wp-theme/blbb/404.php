<?php
/**
 * Page not found.
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/components/title-band', null, array( 'title' => __( 'Page not found', 'blbb' ), 'eyebrow' => '404' ) );
?>
<div class="uk-section">
	<div class="uk-container uk-container-small uk-text-center">
		<p><?php esc_html_e( 'The page you were looking for has moved or no longer exists.', 'blbb' ); ?></p>
		<div class="uk-flex uk-flex-center uk-flex-wrap">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-button-2 uk-text-uppercase uk-margin-small-right uk-margin-small-bottom"><?php esc_html_e( 'Home', 'blbb' ); ?></a>
			<a href="<?php echo esc_url( blbb_contact_url() ); ?>" class="custom-button-2 uk-text-uppercase uk-margin-small-bottom"><?php esc_html_e( 'Contact Us', 'blbb' ); ?></a>
		</div>
	</div>
</div>
<?php
get_footer();
