<?php
/**
 * Photo card for one Team Member ($args['person']). No photo yet: a placeholder silhouette.
 */

defined( 'ABSPATH' ) || exit;

$blbb_person = isset( $args['person'] ) ? $args['person'] : null;
if ( ! $blbb_person ) {
	return;
}
$blbb_name  = get_the_title( $blbb_person );
$blbb_title = (string) get_post_meta( $blbb_person->ID, 'job_title', true );
?>
<div class="person-card">
	<?php if ( has_post_thumbnail( $blbb_person ) ) : ?>
		<?php echo get_the_post_thumbnail( $blbb_person, 'blbb-person', array( 'alt' => $blbb_name, 'loading' => 'lazy' ) ); ?>
	<?php else : ?>
		<div class="person-photo-placeholder"><span uk-icon="icon: user; ratio: 4"></span></div>
	<?php endif; ?>
	<div class="overlay-about">
		<div class="overlay-home-text uk-text-left">
			<h3><?php echo esc_html( $blbb_name ); ?></h3>
			<?php if ( $blbb_title ) : ?>
				<p><span><?php echo esc_html( $blbb_title ); ?></span></p>
			<?php endif; ?>
		</div>
	</div>
</div>
