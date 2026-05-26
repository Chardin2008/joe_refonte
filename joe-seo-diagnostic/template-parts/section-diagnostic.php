<?php
/**
 * Concrete site reading section.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$checks = array(
	array(
		'title' => 'Où sort votre site quand on tape plombier + ville ?',
		'text'  => 'On regarde les recherches que vos clients font vraiment, puis les villes où votre entreprise peut devenir visible.',
	),
	array(
		'title' => 'Votre site donne-t-il envie d’appeler ?',
		'text'  => 'Un bon référencement attire. Une bonne page rassure, explique vite et pousse naturellement vers le contact.',
	),
	array(
		'title' => 'Faut-il améliorer le site ou créer une base neuve ?',
		'text'  => 'Le diagnostic sert à décider proprement : corriger l’existant, créer des pages locales, ou bâtir un site pensé SEO dès le départ.',
	),
);
?>
<section class="section diagnostic concrete-reading" id="diagnostic" aria-labelledby="diagnostic-title">
	<div class="section-head">
		<p class="eyebrow">Lecture concrète</p>
		<h2 id="diagnostic-title">Une lecture simple pour savoir si votre site peut devenir une source de demandes.</h2>
		<p>Pas de faux calculateur. On regarde la réalité : visibilité Google, villes ciblées, confiance, appels et demandes de rendez-vous.</p>
	</div>

	<div class="reading-grid">
		<?php foreach ( $checks as $index => $check ) : ?>
			<article class="reading-card reveal">
				<span>0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
				<h3><?php echo esc_html( $check['title'] ); ?></h3>
				<p><?php echo esc_html( $check['text'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>

	<div class="reading-result">
		<strong>Ce que vous devez obtenir</strong>
		<p>Une réponse claire : pourquoi le site ne sort pas assez, quelles pages créer ou renforcer, et comment transformer la visibilité en contacts.</p>
		<a class="button button-primary" href="#audit">Demander cette lecture</a>
	</div>
</section>
