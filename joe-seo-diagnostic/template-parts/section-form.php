<?php
/**
 * Visibility form.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section form-section form-signature" id="audit" aria-labelledby="form-title">
	<div class="form-grid form-grid-v2 form-signature-grid">
		<div class="form-copy">
			<p class="eyebrow">Passer à l’action</p>
			<h2 id="form-title">Recevoir une première lecture SEO de votre site de plomberie.</h2>
			<p>Vous avez déjà un site, ou vous voulez créer un site pensé pour Google dès le départ ? Envoyez votre ville, votre objectif et votre situation. Top-One-Position vous indique les premiers leviers à regarder.</p>

			<div class="form-promise">
				<strong>Ce que le diagnostic doit clarifier</strong>
				<span>où vous êtes visible aujourd’hui</span>
				<span>quelles villes peuvent générer des demandes</span>
				<span>si le site inspire assez confiance pour déclencher le contact</span>
			</div>

			<div class="form-benefits" aria-label="Ce que le bilan peut analyser">
				<span><b>01</b> Visibilité Google actuelle</span>
				<span><b>02</b> Pages locales à créer ou renforcer</span>
				<span><b>03</b> Freins à l’appel ou à la demande</span>
			</div>
		</div>

		<form class="lead-form lead-form-v2 lead-form-signature" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="joe_seo_diagnostic_lead">
			<?php wp_nonce_field( 'joe_seo_diagnostic_lead', 'joe_seo_diagnostic_nonce' ); ?>
			<div class="form-status">
				<span>Diagnostic local</span>
				<strong>Réponse humaine, pas audit automatique.</strong>
			</div>

			<label>Nom <input type="text" name="name" autocomplete="name"></label>
			<label>Entreprise <input type="text" name="company" autocomplete="organization"></label>
			<label>Ville principale <input type="text" name="city" autocomplete="address-level2"></label>
			<label>Site web <input type="url" name="website" placeholder="https://"></label>
			<label>Téléphone <input type="tel" name="phone" autocomplete="tel"></label>
			<label>Email <input type="email" name="email" autocomplete="email"></label>
			<label class="full">Objectif principal
				<select name="goal">
					<option>Améliorer mon site actuel</option>
					<option>Créer un site référencé</option>
					<option>Obtenir plus d’appels</option>
					<option>Obtenir plus de devis</option>
					<option>Développer plusieurs villes</option>
					<option>Comprendre pourquoi mon site ne sort pas sur Google</option>
				</select>
			</label>
			<label class="full">Message <textarea name="message" rows="4" placeholder="Ville ciblée, situation actuelle, concurrence, objectif..."></textarea></label>
			<button class="button button-primary full" type="submit">Demander ma lecture SEO</button>
			<?php if ( isset( $_GET['lead'] ) && 'sent' === sanitize_key( wp_unslash( $_GET['lead'] ) ) ) : ?>
				<p class="form-note form-note-success full" aria-live="polite">Votre demande a bien été envoyée. Top-One-Position peut maintenant la traiter.</p>
			<?php elseif ( isset( $_GET['lead'] ) && 'error' === sanitize_key( wp_unslash( $_GET['lead'] ) ) ) : ?>
				<p class="form-note form-note-error full" aria-live="polite">L’envoi n’a pas abouti. Vérifiez les champs ou la configuration SMTP.</p>
			<?php else : ?>
				<p class="form-note full" aria-live="polite">Votre demande sera envoyée à l’équipe Top-One-Position.</p>
			<?php endif; ?>
		</form>
	</div>
</section>
