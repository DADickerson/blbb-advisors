<?php
/**
 * Team: one tab per Team Group, each showing that group's Team Members as photo cards.
 * A tab's "Link id" (e.g. team-advisors) lets menus link straight to it: /about/#team-advisors.
 */

defined( 'ABSPATH' ) || exit;

$blbb_tabs = array();
foreach ( (array) get_sub_field( 'tabs' ) as $blbb_tab ) {
	if ( empty( $blbb_tab['group'] ) ) {
		continue;
	}
	$blbb_people = blbb_team_members( (int) $blbb_tab['group'] );
	if ( $blbb_people ) {
		$blbb_tab['people'] = $blbb_people;
		$blbb_tabs[]        = $blbb_tab;
	}
}
$blbb_cols = '4' === (string) get_sub_field( 'columns' ) ? 4 : 2;
$blbb_uid  = wp_unique_id( 'blbb-team-' );
?>
<div<?php echo blbb_anchor_attr( get_sub_field( 'anchor' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> class="team-section" data-team-tabs>
	<div class="uk-section slide-section uk-section-large uk-padding-remove-bottom">
		<div class="uk-container-alt lets-talk uk-text-center">
			<h2><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( get_sub_field( 'text' ) ) : ?>
				<p class="width-62 uk-align-center uk-margin-large-bottom"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
			<?php endif; ?>
			<?php if ( count( $blbb_tabs ) > 1 ) : ?>
				<div class="uk-container uk-align-center uk-margin-top uk-flex uk-flex-center">
					<div class="tab-row" role="tablist">
						<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
							<div>
								<button class="title-button uk-text-uppercase<?php echo 0 === $blbb_i ? ' active' : ''; ?>" type="button" role="tab" id="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>" aria-controls="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-selected="<?php echo 0 === $blbb_i ? 'true' : 'false'; ?>"<?php echo ! empty( $blbb_tab['anchor'] ) ? ' data-hash="' . esc_attr( sanitize_title( $blbb_tab['anchor'] ) ) . '"' : ''; ?>><?php echo esc_html( $blbb_tab['label'] ); ?></button>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php foreach ( $blbb_tabs as $blbb_i => $blbb_tab ) : ?>
		<div class="uk-text-center uk-text-contrast uk-section-slider" role="tabpanel" id="<?php echo esc_attr( $blbb_uid . '-panel-' . $blbb_i ); ?>" aria-labelledby="<?php echo esc_attr( $blbb_uid . '-tab-' . $blbb_i ); ?>"<?php echo 0 === $blbb_i ? '' : ' hidden'; ?>>
			<div class="uk-container">
				<ul class="team-grid uk-grid-small uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-<?php echo (int) $blbb_cols; ?>@m uk-flex-center" uk-grid>
					<?php foreach ( $blbb_tab['people'] as $blbb_person ) : ?>
						<li><?php get_template_part( 'template-parts/components/person-card', null, array( 'person' => $blbb_person ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endforeach; ?>
</div>
