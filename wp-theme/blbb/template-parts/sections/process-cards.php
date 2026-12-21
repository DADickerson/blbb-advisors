<?php
/**
 * Blue band with numbered step cards ("Our Investment Process").
 */

defined( 'ABSPATH' ) || exit;

$blbb_cards = array_filter( (array) get_sub_field( 'cards' ) );
?>
<div class="uk-section uk-section-large uk-section-primary uk-text-contrast uk-text-center process-band">
	<div class="uk-container-alt lets-talk">
		<h2 class="uk-text-light process-title"><?php echo blbb_heading( get_sub_field( 'heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p class="uk-width-3-5@m uk-align-center"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $blbb_cards ) : ?>
			<div class="uk-container uk-margin-large-top">
				<ol class="uk-child-width-1-2@m uk-child-width-1-4@l uk-grid-match process-list" uk-grid>
					<?php foreach ( array_values( $blbb_cards ) as $blbb_i => $blbb_card ) : ?>
						<li>
							<div class="uk-card uk-card-body uk-text-left padding-20px process-card">
								<span class="process-number" aria-hidden="true"><?php echo (int) ( $blbb_i + 1 ); ?>.</span>
								<h3 class="card-titles"><?php echo esc_html( $blbb_card['title'] ); ?></h3>
								<p class="card-texts"><?php echo esc_html( $blbb_card['text'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endif; ?>
	</div>
</div>
