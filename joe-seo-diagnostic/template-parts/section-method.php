<?php
/**
 * Method section.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps = array(
	array( 'Voir la bataille', 'Identifier les villes, les requêtes Google et les concurrents déjà visibles.' ),
	array( 'Construire les portes d’entrée', 'Créer ou renforcer les pages locales qui répondent aux recherches des habitants.' ),
	array( 'Donner confiance', 'Améliorer le contenu, les preuves, les liens et les signaux qui rassurent Google et le client.' ),
	array( 'Déclencher le contact', 'Rendre l’appel, le devis ou la demande de rendez-vous évident sur chaque page importante.' ),
);
?>
<section class="section method method-reboot" id="methode" aria-labelledby="method-title">
	<div class="section-head">
		<p class="eyebrow">Méthode Top-One-Position</p>
		<h2 id="method-title">Une méthode faite pour transformer une recherche Google en demande réelle.</h2>
		<p>Cédric Paul ne vend pas du jargon. Il construit une trajectoire lisible : être trouvé, être compris, être contacté.</p>
	</div>

	<div class="method-board method-board-premium">
		<div class="method-board-intro">
			<span>Référencement naturel</span>
			<strong>De la ville ciblée à l’appel entrant.</strong>
			<p>Chaque étape doit servir une chose : faire apparaître l’entreprise au bon endroit, puis donner envie de la contacter.</p>
		</div>
		<div class="method-steps method-steps-premium">
			<?php foreach ( $steps as $index => $step ) : ?>
				<article>
					<span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $step[0] ); ?></h3>
					<p><?php echo esc_html( $step[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
