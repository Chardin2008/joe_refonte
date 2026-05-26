<?php
/**
 * Problem cards.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cards = array(
	array(
		'label'  => 'Recherche',
		'title'  => 'Le client ne cherche pas longtemps.',
		'text'   => 'Quand il tape “plombier + ville”, il clique vite sur l’entreprise visible, claire et rassurante.',
		'impact' => 'Décision rapide',
	),
	array(
		'label'  => 'Concurrence',
		'title'  => 'Le concurrent visible prend la place.',
		'text'   => 'Même avec une bonne équipe terrain, une entreprise absente des bons résultats Google laisse passer des appels.',
		'impact' => 'Appels captés ailleurs',
	),
	array(
		'label'  => 'Mesure',
		'title'  => 'Les pertes restent invisibles.',
		'text'   => 'Sans suivi des requêtes, des villes et des demandes, on ne voit pas combien de contacts le site pourrait générer.',
		'impact' => 'Potentiel non exploité',
	),
);
?>
<section class="section problem" aria-labelledby="problem-title">
	<div class="section-head">
		<p class="eyebrow">Le vrai problème</p>
		<h2 id="problem-title">Vos concurrents ne gagnent pas toujours parce qu’ils sont meilleurs. Souvent, ils sont trouvés avant vous.</h2>
		<p>Plombier Visible transforme cette question en diagnostic simple : où votre site apparaît-il, où disparaît-il, et quelles villes peuvent devenir des sources d’appels ?</p>
	</div>

	<div class="problem-flow" aria-label="Parcours d’une demande locale">
		<span>Recherche Google</span>
		<i></i>
		<span>Résultat visible</span>
		<i></i>
		<span>Appel ou demande</span>
	</div>

	<div class="card-grid problem-grid">
		<?php foreach ( $cards as $index => $card ) : ?>
			<article class="problem-card reveal">
				<span>0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
				<small><?php echo esc_html( $card['label'] ); ?></small>
				<h3><?php echo esc_html( $card['title'] ); ?></h3>
				<p><?php echo esc_html( $card['text'] ); ?></p>
				<strong><?php echo esc_html( $card['impact'] ); ?></strong>
			</article>
		<?php endforeach; ?>
	</div>
</section>
