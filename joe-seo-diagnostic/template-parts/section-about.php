<?php
/**
 * About section.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$portrait_candidates = array(
	'assets/img/cedric-paul.webp',
	'assets/img/cedric-paul.jpg',
	'assets/img/cedric-paul.jpeg',
	'assets/img/cedric-paul.png',
);

$portrait_uri = '';
foreach ( $portrait_candidates as $portrait_candidate ) {
	if ( file_exists( get_theme_file_path( $portrait_candidate ) ) ) {
		$portrait_uri = get_theme_file_uri( $portrait_candidate );
		break;
	}
}

$top_one_logo = get_theme_file_uri( 'assets/img/logo Top one position.png' );
?>
<section class="section about about-premium about-signature" id="apropos" aria-labelledby="about-title">
	<div class="section-head about-heading">
		<p class="eyebrow">Qui pilote le diagnostic</p>
		<h2 id="about-title">Une lecture SEO menée par quelqu’un qui regarde d’abord le business.</h2>
		<p>Cédric Paul et Top-One-Position accompagnent les entreprises qui veulent être trouvées, comprises et contactées au moment où le client cherche.</p>
	</div>

	<div class="about-grid about-grid-v2 about-signature-grid">
		<article class="person-card person-card-v2 cedric-card">
			<div class="portrait-stage">
				<div class="portrait-frame <?php echo $portrait_uri ? 'has-portrait' : 'is-placeholder'; ?>">
					<?php if ( $portrait_uri ) : ?>
						<img src="<?php echo esc_url( $portrait_uri ); ?>" alt="<?php esc_attr_e( 'Portrait de Cédric Paul', 'joe-seo-diagnostic' ); ?>" loading="lazy" decoding="async">
					<?php else : ?>
						<span>Photo Cédric Paul à intégrer</span>
						<small>Déposer : assets/img/cedric-paul.jpg</small>
					<?php endif; ?>
				</div>
				<div class="portrait-signal">
					<span>pilotage</span>
					<strong>SEO local</strong>
				</div>
				<div class="portrait-card-mini">
					<span>Objectif</span>
					<strong>demandes qualifiées</strong>
				</div>
			</div>

			<div class="cedric-identity">
				<p class="eyebrow">Cédric Paul</p>
				<h3>Dirigeant de Top-One-Position</h3>
				<p>Il traduit les données SEO en décisions simples : quelles villes viser, quelles pages créer, quels freins lever, et comment faire du site une vraie source de contacts.</p>
			</div>
		</article>

		<article class="agency-card agency-card-v2 agency-signature-card">
			<p class="eyebrow">Top-One-Position</p>
			<h3>Un accompagnement pour les plombiers qui veulent que Google devienne un canal commercial.</h3>
			<p>Le travail ne consiste pas à rendre un site “joli”. Il consiste à le rendre visible sur les bonnes recherches, crédible au bon moment, et suffisamment clair pour déclencher un appel ou une demande.</p>

			<div class="agency-focus agency-focus-premium">
				<span><b>Référencement local</b><small>sortir sur les recherches ville par ville</small></span>
				<span><b>Pages utiles</b><small>répondre aux besoins réels des habitants</small></span>
				<span><b>Conversion</b><small>rendre le contact évident et rassurant</small></span>
			</div>

			<div class="agency-proofline agency-proofline-premium">
				<span>Audit</span>
				<i></i>
				<span>Pages locales</span>
				<i></i>
				<span>Autorité</span>
				<i></i>
				<span>Demandes</span>
			</div>

			<div class="agency-logo-lockup">
				<span>Signature agence</span>
				<img src="<?php echo esc_url( $top_one_logo ); ?>" alt="<?php esc_attr_e( 'Top-One-Position', 'joe-seo-diagnostic' ); ?>" width="248" height="84" loading="lazy" decoding="async">
			</div>
		</article>
	</div>
</section>
