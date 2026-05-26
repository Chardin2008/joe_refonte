<?php
/**
 * Hero section.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cedric_photo = get_theme_file_path( 'assets/img/cedric-paul.png' );
$cedric_url   = file_exists( $cedric_photo ) ? get_theme_file_uri( 'assets/img/cedric-paul.png' ) : '';
?>
<section class="hero hero-wow" aria-labelledby="hero-title">
	<div class="hero-copy hero-wow-copy">
		<div class="hero-trustline">
			<span>Cas réel Selfcity</span>
			<span>Référencement naturel plomberie</span>
		</div>

		<p class="eyebrow">SEO plombier par Top-One-Position</p>
		<h1 id="hero-title">Vos concurrents ne sont pas meilleurs. Ils sont plus visibles.</h1>
		<p class="hero-lead">Cédric Paul a accompagné Selfcity pour remonter sur Google quand un habitant tape simplement <strong>plombier + ville</strong>. Résultat à vérifier : Selfcity ressort 1er à Bordeaux et 2e à Toulouse.</p>

		<div class="hero-author">
			<?php if ( $cedric_url ) : ?>
				<img src="<?php echo esc_url( $cedric_url ); ?>" alt="Cédric Paul, dirigeant de Top-One-Position" width="84" height="84" />
			<?php else : ?>
				<span class="author-initials" aria-hidden="true">CP</span>
			<?php endif; ?>
			<div>
				<strong>Cédric Paul</strong>
				<span>Dirigeant de Top-One-Position · SEO local · Acquisition de demandes</span>
			</div>
		</div>

		<div class="hero-actions">
			<a class="button button-primary" href="#audit">Je veux savoir où sort mon site</a>
			<a class="button button-secondary" href="#selfcity">Voir les preuves Selfcity</a>
		</div>
	</div>

	<div class="hero-wow-board" aria-label="Exemple visuel de remontée Google">
		<div class="search-glass">
			<span>Recherche Google</span>
			<strong>plombier bordeaux</strong>
		</div>

		<div class="rank-transformation">
			<div class="rank-card rank-before">
				<span>Avant</span>
				<strong>16e</strong>
				<small>quasi invisible pour un client pressé</small>
			</div>
			<div class="rank-arrow" aria-hidden="true">
				<span></span>
			</div>
			<div class="rank-card rank-after">
				<span>Après le travail SEO</span>
				<strong>1er</strong>
				<small>Selfcity sur Bordeaux</small>
			</div>
		</div>

		<div class="city-proof-row">
			<a class="city-proof-pill" href="#selfcity">
				<span>Bordeaux</span>
				<strong>1er</strong>
				<small>plombier bordeaux</small>
			</a>
			<a class="city-proof-pill" href="#selfcity">
				<span>Toulouse</span>
				<strong>2e</strong>
				<small>plombier toulouse</small>
			</a>
		</div>

		<div class="call-signal">
			<div class="phone-ring" aria-hidden="true">Appel</div>
			<div>
				<span>Impact concret</span>
				<strong>Le client voit votre entreprise au moment exact où il cherche un plombier.</strong>
			</div>
		</div>
	</div>
</section>
