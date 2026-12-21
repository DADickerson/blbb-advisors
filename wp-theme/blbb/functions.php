<?php
/**
 * BLBB Advisors theme.
 */

defined( 'ABSPATH' ) || exit;

define( 'BLBB_VERSION', '1.0.2' );
define( 'BLBB_DIR', get_template_directory() );
define( 'BLBB_URI', get_template_directory_uri() );

require BLBB_DIR . '/inc/setup.php';
require BLBB_DIR . '/inc/helpers.php';
require BLBB_DIR . '/inc/post-types.php';
require BLBB_DIR . '/inc/acf.php';
require BLBB_DIR . '/inc/acf-fields.php';
require BLBB_DIR . '/inc/forms.php';
require BLBB_DIR . '/inc/seed.php';

require get_template_directory() . '/inc/meta-description.php';
