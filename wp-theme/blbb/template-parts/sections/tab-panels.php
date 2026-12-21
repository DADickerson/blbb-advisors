<?php
/**
 * List of tabs on the left, the chosen tab's columns on the right (service details, grants,
 * annual reports). Each section works on its own, so a page can have more than one.
 */

defined( 'ABSPATH' ) || exit;

$blbb_tabs = array_values( array_filter( (array) get_sub_field( 'tabs' ), function ( $t ) {
	return ! empty( $t['label'] );
} ) );
if ( ! $blbb_tabs ) {
	return;
}
$blbb_uid = wp_unique_id( 'blbb-tabs-' );
?>
<div<?php echo blbb_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="uk-section tab-panels-section">
	<?php if ( get_sub_field( 'heading' ) || get_sub_field( 'text' ) ) : ?>
		<div class="uk-container-alt lets-talk uk-text-center tab-panels-head">
			<?php if ( get_sub_field( 'heading' ) ) : ?>
				<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?>
				<p class="width-68 uk-align-center uk-margin-large-bottom"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="uk-container" data-tab-panels>
		<div class="uk-child-width-expand@s uk-grid" uk-grid>
			<div class="uk-width-1-4@m width-30">
				<div class="uk-card padding-20px tab-list" role="tablist" aria-orientation="vertical">
					<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
						<button type="button" class="listed<?php echo 0 === $blbb_i ? ' active-item' : ''; ?>" role="tab" id="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>" aria-controls="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-selected="<?php echo 0 === $blbb_i ? 'true' : 'false'; ?>"<?php echo 0 === $blbb_i ? '' : ' tabindex="-1"'; ?>>
							<h5><?php echo esc_html( $blbb_tab['label'] ); ?></h5>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="grid-content">
				<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
					<?php
					$blbb_cols = array_values( array_filter( (array) ( isset( $blbb_tab['columns'] ) ? $blbb_tab['columns'] : array() ), function ( $c ) {
						return ! empty( $c['content'] );
					} ) );
					$blbb_n    = max( 1, min( 3, count( $blbb_cols ) ) );
					?>
					<div class="content uk-card" role="tabpanel" id="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-labelledby="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>"<?php echo 0 === $blbb_i ? '' : ' hidden'; ?>>
						<div class="uk-child-width-1-<?php echo (int) $blbb_n; ?>@s uk-grid" uk-grid>
							<?php foreach ( $blbb_cols as $blbb_col ) : ?>
								<div><div class="uk-card tab-column"><?php echo wp_kses_post( $blbb_col['content'] ); ?></div></div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
