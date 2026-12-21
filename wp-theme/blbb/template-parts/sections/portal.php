<?php
/**
 * Client Portal: app buttons, the portal log-in box (posts to the provider's address) and
 * the custodian log-in cards.
 */

defined( 'ABSPATH' ) || exit;

$blbb_apps       = array_filter( (array) get_sub_field( 'apps' ) );
$blbb_action     = get_sub_field( 'login_action' );
$blbb_custodians = array_filter( (array) get_sub_field( 'custodians' ) );
?>
<div class="portal-hero">
	<div class="uk-container">
		<div class="uk-grid-large uk-flex-middle" uk-grid>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<p class="uk-text-light uk-text-uppercase letter-spacing hero-eyebrow"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h1 class="uk-text-light"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : get_the_title() ); ?></h1>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="portal-intro"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $blbb_apps ) : ?>
					<div class="button-wrapper uk-flex uk-flex-wrap">
						<?php foreach ( $blbb_apps as $blbb_app ) : ?>
							<?php
							if ( empty( $blbb_app['link']['url'] ) ) {
								continue;
							}
							$blbb_icon = isset( $blbb_app['icon'] ) && 'none' !== $blbb_app['icon'] ? '<i class="fab fa-' . esc_attr( $blbb_app['icon'] ) . ' fa-lg portal-app-icon" aria-hidden="true"></i> ' : '';
							?>
							<a href="<?php echo esc_url( $blbb_app['link']['url'] ); ?>" class="custom-button uk-text-uppercase uk-margin-small-right uk-margin-small-bottom"<?php echo ! empty( $blbb_app['link']['target'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $blbb_icon . esc_html( $blbb_app['link']['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="uk-width-2-5@m">
				<div class="portal-card">
					<h2><?php echo esc_html( get_sub_field( 'login_heading' ) ); ?></h2>
					<?php if ( $blbb_action ) : ?>
						<form class="site-form" action="<?php echo esc_url( $blbb_action ); ?>" method="post">
							<div class="uk-margin">
								<label class="uk-form-label" for="portal-username"><?php esc_html_e( 'Username', 'blbb' ); ?></label>
								<input class="uk-input blue-background white-placeholder" id="portal-username" name="username" type="text" placeholder="<?php esc_attr_e( 'Username', 'blbb' ); ?>" autocomplete="username">
							</div>
							<div class="uk-margin">
								<label class="uk-form-label" for="portal-password"><?php esc_html_e( 'Password', 'blbb' ); ?></label>
								<input class="uk-input blue-background white-placeholder" id="portal-password" name="password" type="password" placeholder="<?php esc_attr_e( 'Password', 'blbb' ); ?>" autocomplete="current-password">
							</div>
							<div class="portal-actions">
								<button type="submit" class="custom-button uk-text-uppercase"><?php esc_html_e( 'Log In', 'blbb' ); ?></button>
								<?php if ( get_sub_field( 'forgot_url' ) ) : ?>
									<a href="<?php echo esc_url( get_sub_field( 'forgot_url' ) ); ?>" class="portal-forgot"><?php esc_html_e( 'Forgot password?', 'blbb' ); ?></a>
								<?php endif; ?>
							</div>
						</form>
					<?php else : ?>
						<p class="portal-pending"><?php esc_html_e( 'The secure log-in will appear here once the portal address is added (edit this page → Client Portal section).', 'blbb' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php if ( $blbb_custodians ) : ?>
	<div class="uk-section portal-custodians">
		<div class="uk-container">
			<div class="uk-grid-large" uk-grid>
				<div class="uk-width-1-3@m">
					<h2 class="custodian-heading"><?php echo esc_html( get_sub_field( 'custodians_heading' ) ); ?></h2>
					<?php if ( get_sub_field( 'custodians_text' ) ) : ?>
						<p><?php echo esc_html( get_sub_field( 'custodians_text' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="uk-width-expand@m">
					<div class="uk-child-width-1-3@s uk-grid-match" uk-grid>
						<?php foreach ( $blbb_custodians as $blbb_c ) : ?>
							<div>
								<div class="custodian-card">
									<h3><?php echo esc_html( $blbb_c['name'] ); ?></h3>
									<?php if ( ! empty( $blbb_c['text'] ) ) : ?>
										<p><?php echo esc_html( $blbb_c['text'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $blbb_c['url'] ) ) : ?>
										<a href="<?php echo esc_url( $blbb_c['url'] ); ?>" class="custodian-link" target="_blank" rel="noopener"><?php esc_html_e( 'Log In', 'blbb' ); ?> &rarr;<span class="uk-hidden-visually"> <?php echo esc_html( $blbb_c['name'] ); ?></span></a>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>
