<?php
/**
 * 404 template.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="basic-page">
	<p class="eyebrow">Erreur 404</p>
	<h1>Page introuvable</h1>
	<p>Cette page n’existe pas ou a été déplacée.</p>
	<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour au diagnostic</a>
</section>
<?php
get_footer();
