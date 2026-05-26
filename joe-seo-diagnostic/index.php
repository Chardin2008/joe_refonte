<?php
/**
 * Index fallback.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="basic-page">
	<h1><?php bloginfo( 'name' ); ?></h1>
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			the_title( '<h2>', '</h2>' );
			the_excerpt();
		endwhile;
	else :
		echo '<p>Aucun contenu à afficher.</p>';
	endif;
	?>
</section>
<?php
get_footer();
