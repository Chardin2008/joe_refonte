<?php
/**
 * Front page.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();

		if ( has_block( 'joe-seo/hero', get_the_ID() ) ) {
			the_content();
		} else {
			joe_seo_diagnostic_render_default_sections();
		}
	}
} else {
	joe_seo_diagnostic_render_default_sections();
}

get_footer();
