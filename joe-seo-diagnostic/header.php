<?php
/**
 * Header.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_front = is_front_page();
$top_one_logo = get_theme_file_uri( 'assets/img/logo Top one position.png' );
$links    = array(
	'Visibilité' => $is_front ? '#diagnostic' : home_url( '/#diagnostic' ),
	'Selfcity'   => $is_front ? '#selfcity' : home_url( '/#selfcity' ),
	'Méthode'    => $is_front ? '#methode' : home_url( '/#methode' ),
	'À propos'   => $is_front ? '#apropos' : home_url( '/#apropos' ),
	'Contact'    => $is_front ? '#audit' : home_url( '/#audit' ),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Aller au contenu', 'joe-seo-diagnostic' ); ?></a>

<header class="site-header" data-site-header>
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Accueil Plombier Visible', 'joe-seo-diagnostic' ); ?>">
		<span><?php echo esc_html( joe_seo_diagnostic_theme_text( 'brand_name' ) ); ?></span>
		<small><?php echo esc_html( joe_seo_diagnostic_theme_text( 'brand_subtitle' ) ); ?></small>
	</a>

	<div class="header-partner" aria-label="<?php esc_attr_e( 'Partenaire Top-One-Position', 'joe-seo-diagnostic' ); ?>">
		<span>par</span>
		<img src="<?php echo esc_url( $top_one_logo ); ?>" alt="<?php esc_attr_e( 'Top-One-Position', 'joe-seo-diagnostic' ); ?>" width="177" height="60">
	</div>

	<button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'joe-seo-diagnostic' ); ?>">
		<span></span>
		<span></span>
	</button>

	<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'joe-seo-diagnostic' ); ?>">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => false,
					'items_wrap'     => '%3$s',
					'depth'          => 1,
				)
			);
		} else {
			foreach ( $links as $label => $url ) {
				printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
			}
		}
		?>
	</nav>

	<a class="header-cta" href="<?php echo esc_url( $is_front ? '#audit' : home_url( '/#audit' ) ); ?>"><?php echo esc_html( joe_seo_diagnostic_theme_text( 'header_cta' ) ); ?></a>
</header>

<main class="site-main" id="main-content" tabindex="-1">
