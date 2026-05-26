<?php
/**
 * Selfcity proof section.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bordeaux_capture = file_exists( get_theme_file_path( 'assets/img/selfcity-bordeaux.png' ) )
	? get_theme_file_uri( 'assets/img/selfcity-bordeaux.png' )
	: '';

$toulouse_capture = file_exists( get_theme_file_path( 'assets/img/selfcity-toulouse.png' ) )
	? get_theme_file_uri( 'assets/img/selfcity-toulouse.png' )
	: '';
?>
<section class="section selfcity" id="selfcity" aria-labelledby="selfcity-title">
	<div class="section-head">
		<p class="eyebrow">Cas Selfcity</p>
		<h2 id="selfcity-title">Selfcity : de la 16e position aux premières places visibles.</h2>
		<p>Le travail de référencement naturel réalisé par Cédric Paul et Top-One-Position a permis à Selfcity de ressortir sur des recherches locales très concrètes : <strong>plombier bordeaux</strong> et <strong>plombier toulouse</strong>.</p>
	</div>

	<div class="proof-board proof-board-v3">
		<div class="proof-intro selfcity-simple">
			<span>Référencement naturel</span>
			<strong>Quand un client tape “plombier + ville”, il ne cherche pas une théorie SEO. Il cherche l’entreprise qu’il va appeler.</strong>
			<p>Voici deux preuves visuelles. Elles sont vérifiables directement sur Google, avec une réserve normale : les résultats peuvent varier selon la date, la géolocalisation et l’appareil utilisé.</p>
			<div class="proof-rise">
				<span>Départ observé : autour de la 16e position</span>
				<i></i>
				<strong>Arrivée : top visible Google</strong>
			</div>
		</div>

		<div class="selfcity-context">
			<div>
				<span>Travail réalisé par</span>
				<strong>Cédric Paul</strong>
				<small>Top-One-Position</small>
			</div>
			<div>
				<span>Levier</span>
				<strong>Référencement naturel</strong>
				<small>pages locales, contenu, autorité, conversion</small>
			</div>
			<div>
				<span>But business</span>
				<strong>Être vu au moment du besoin</strong>
				<small>avant que le client appelle un concurrent</small>
			</div>
		</div>

		<div class="proof-city proof-city-featured has-capture">
			<div class="proof-city-head">
				<strong>Bordeaux</strong>
				<em>1er sur Bordeaux</em>
			</div>
			<div class="proof-ranking">
				<span>Mot-clé tapé</span>
				<b>plombier bordeaux</b>
				<strong>Selfcity ressort 1er</strong>
			</div>
			<div class="proof-serp-card proof-capture-card">
				<?php if ( $bordeaux_capture ) : ?>
					<button class="capture-open" type="button" data-lightbox-src="<?php echo esc_url( $bordeaux_capture ); ?>" data-lightbox-alt="<?php esc_attr_e( 'Capture Google Selfcity premier sur la recherche plombier Bordeaux', 'joe-seo-diagnostic' ); ?>" aria-label="<?php esc_attr_e( 'Afficher la capture Bordeaux en grand', 'joe-seo-diagnostic' ); ?>">
						<img src="<?php echo esc_url( $bordeaux_capture ); ?>" alt="<?php esc_attr_e( 'Capture Google Selfcity premier sur la recherche plombier Bordeaux', 'joe-seo-diagnostic' ); ?>" loading="lazy" decoding="async">
					</button>
				<?php else : ?>
					<small>Capture Bordeaux à ajouter</small>
				<?php endif; ?>
				<p class="proof-story">Un habitant a besoin d’un plombier sur Bordeaux. Il tape “plombier bordeaux” sur Google : Selfcity apparaît en première position. C’est exactement le type de visibilité qui peut déclencher un appel.</p>
			</div>
		</div>

		<div class="proof-city proof-city-featured has-capture">
			<div class="proof-city-head">
				<strong>Toulouse</strong>
				<em>2e sur Toulouse</em>
			</div>
			<div class="proof-ranking">
				<span>Mot-clé tapé</span>
				<b>plombier toulouse</b>
				<strong>Selfcity ressort 2e</strong>
			</div>
			<div class="proof-serp-card proof-capture-card">
				<?php if ( $toulouse_capture ) : ?>
					<button class="capture-open" type="button" data-lightbox-src="<?php echo esc_url( $toulouse_capture ); ?>" data-lightbox-alt="<?php esc_attr_e( 'Capture Google Selfcity deuxième sur la recherche plombier Toulouse', 'joe-seo-diagnostic' ); ?>" aria-label="<?php esc_attr_e( 'Afficher la capture Toulouse en grand', 'joe-seo-diagnostic' ); ?>">
						<img src="<?php echo esc_url( $toulouse_capture ); ?>" alt="<?php esc_attr_e( 'Capture Google Selfcity deuxième sur la recherche plombier Toulouse', 'joe-seo-diagnostic' ); ?>" loading="lazy" decoding="async">
					</button>
				<?php else : ?>
					<small>Capture Toulouse à ajouter</small>
				<?php endif; ?>
				<p class="proof-story">Un habitant a besoin d’un plombier sur Toulouse. Il tape “plombier toulouse” sur Google : Selfcity apparaît en deuxième position. La marque devient visible au moment où le besoin existe.</p>
			</div>
		</div>
	</div>
</section>
