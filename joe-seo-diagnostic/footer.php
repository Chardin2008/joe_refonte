<?php
/**
 * Footer.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$top_one_logo = get_theme_file_uri( 'assets/img/logo Top one position.png' );
$footer_contact = joe_seo_diagnostic_theme_text( 'footer_contact' );
$footer_contact_url = is_email( $footer_contact ) ? 'mailto:' . $footer_contact : 'https://' . preg_replace( '#^https?://#', '', $footer_contact );
?>
</main>

<footer class="footer-signature">
	<div class="footer-topline">
		<div class="footer-brand">
			<div class="footer-brand-line">
				<strong><?php echo esc_html( joe_seo_diagnostic_theme_text( 'brand_name' ) ); ?></strong>
				<img class="footer-partner-logo" src="<?php echo esc_url( $top_one_logo ); ?>" alt="<?php esc_attr_e( 'Top-One-Position', 'joe-seo-diagnostic' ); ?>" width="206" height="70" loading="lazy" decoding="async">
			</div>
			<p><?php echo esc_html( joe_seo_diagnostic_theme_text( 'footer_text' ) ); ?></p>
		</div>

		<a class="footer-cta" href="<?php echo esc_url( home_url( '/#audit' ) ); ?>"><?php echo esc_html( joe_seo_diagnostic_theme_text( 'footer_cta' ) ); ?></a>
	</div>

	<div class="footer-grid">
		<div class="footer-contact">
			<span>Contact</span>
			<a href="<?php echo esc_url( $footer_contact_url ); ?>"><?php echo esc_html( $footer_contact ); ?></a>
		</div>

		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Liens footer', 'joe-seo-diagnostic' ); ?>">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a>
				<a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>">Politique de confidentialité</a>
				<a href="<?php echo esc_url( home_url( '/#selfcity' ) ); ?>">Cas Selfcity</a>
				<?php
			}
			?>
		</nav>
	</div>

	<p class="copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( joe_seo_diagnostic_theme_text( 'copyright_name' ) ); ?>. Tous droits réservés.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
