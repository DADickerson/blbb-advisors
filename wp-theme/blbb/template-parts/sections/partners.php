<?php
/**
 * Partner logos with one tab per category ("Our Partnerships").
 */

defined( 'ABSPATH' ) || exit;

$blbb_tabs = array_values( array_filter( (array) get_sub_field( 'tabs' ), function ( $t ) {
	return ! empty( $t['label'] ) && ! empty( $t['logos'] );
} ) );
$blbb_uid  = wp_unique_id( 'blbb-partners-' );
?>
<div class="partners-section" data-team-tabs>
	<div class="uk-section slide-section uk-section-large uk-padding-remove-bottom">
		<div class="uk-container-alt lets-talk uk-text-center">
			<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( get_sub_field( 'text' ) ) : ?>
				<p class="width-60 uk-align-center uk-margin-large-bottom"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
			<?php endif; ?>
			<?php if ( count( $blbb_tabs ) > 1 ) : ?>
				<div class="uk-container uk-align-center uk-margin-top uk-flex uk-flex-center">
					<div class="tab-row" role="tablist">
						<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
							<div>
								<button class="title-button uk-text-uppercase<?php echo 0 === $blbb_i ? ' active' : ''; ?>" type="button" role="tab" id="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>" aria-controls="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-selected="<?php echo 0 === $blbb_i ? 'true' : 'false'; ?>"><?php echo esc_html( $blbb_tab['label'] ); ?></button>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
		<div class="uk-section-slider uk-margin-large-bottom" role="tabpanel" id="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-labelledby="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>"<?php echo 0 === $blbb_i ? '' : ' hidden'; ?>>
			<div class="uk-container">
				<ul class="uk-grid-small uk-child-width-1-2 uk-child-width-1-4@m uk-flex-center" uk-grid>
					<?php foreach ( (array) $blbb_tab['logos'] as $blbb_logo ) : ?>
						<li><div class="partner-logo"><?php echo blbb_img( $blbb_logo, array(), 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endforeach; ?>
</div>
