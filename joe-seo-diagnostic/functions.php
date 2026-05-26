<?php
/**
 * Theme functions.
 *
 * @package JoeSeoDiagnostic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function joe_seo_diagnostic_asset_version( string $relative_path ): string {
	$file = get_theme_file_path( $relative_path );

	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

function joe_seo_diagnostic_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'joe-seo-diagnostic' ),
			'footer'  => __( 'Menu footer', 'joe-seo-diagnostic' ),
		)
	);

	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'joe_seo_diagnostic_setup' );

function joe_seo_diagnostic_assets(): void {
	wp_enqueue_style(
		'joe-seo-diagnostic-style',
		get_stylesheet_uri(),
		array(),
		joe_seo_diagnostic_asset_version( 'style.css' )
	);

	wp_enqueue_style(
		'joe-seo-diagnostic-main',
		get_theme_file_uri( 'assets/css/main.css' ),
		array( 'joe-seo-diagnostic-style' ),
		joe_seo_diagnostic_asset_version( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'joe-seo-diagnostic-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		joe_seo_diagnostic_asset_version( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'joe_seo_diagnostic_assets' );

function joe_seo_diagnostic_sections(): array {
	return array(
		'loader'     => array(
			'title'       => __( 'Accueil - Loader', 'joe-seo-diagnostic' ),
			'description' => __( 'Animation d’entrée premium avant la landing.', 'joe-seo-diagnostic' ),
		),
		'hero'       => array(
			'title'       => __( 'Accueil - Hero', 'joe-seo-diagnostic' ),
			'description' => __( 'Promesse principale, preuve immédiate et CTA.', 'joe-seo-diagnostic' ),
		),
		'selfcity'   => array(
			'title'       => __( 'Accueil - Selfcity', 'joe-seo-diagnostic' ),
			'description' => __( 'Captures et preuve de visibilité locale Bordeaux / Toulouse.', 'joe-seo-diagnostic' ),
		),
		'problem'    => array(
			'title'       => __( 'Accueil - Problème', 'joe-seo-diagnostic' ),
			'description' => __( 'Pourquoi les concurrents captent les appels.', 'joe-seo-diagnostic' ),
		),
		'diagnostic' => array(
			'title'       => __( 'Accueil - Diagnostic', 'joe-seo-diagnostic' ),
			'description' => __( 'Ce que le diagnostic analyse avant de recommander une action.', 'joe-seo-diagnostic' ),
		),
		'method'     => array(
			'title'       => __( 'Accueil - Méthode', 'joe-seo-diagnostic' ),
			'description' => __( 'Méthode de transformation Google vers demandes.', 'joe-seo-diagnostic' ),
		),
		'about'      => array(
			'title'       => __( 'Accueil - À propos', 'joe-seo-diagnostic' ),
			'description' => __( 'Autorité, agence et signature de marque.', 'joe-seo-diagnostic' ),
		),
		'form'       => array(
			'title'       => __( 'Accueil - Formulaire', 'joe-seo-diagnostic' ),
			'description' => __( 'Formulaire de demande envoyé par SMTP.', 'joe-seo-diagnostic' ),
		),
		'final-cta'  => array(
			'title'       => __( 'Accueil - CTA final', 'joe-seo-diagnostic' ),
			'description' => __( 'Dernière incitation à demander la lecture SEO.', 'joe-seo-diagnostic' ),
		),
	);
}

function joe_seo_diagnostic_editable_sections(): array {
	return array(
		'loader'     => array(
			'title'       => __( 'Accueil - Loader', 'joe-seo-diagnostic' ),
			'description' => __( 'Animation de marque avant la landing.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'loader_brand' => array( 'label' => __( 'Nom de marque', 'joe-seo-diagnostic' ), 'default' => 'TOP-ONE-POSITION' ),
				'loader_text'  => array( 'label' => __( 'Texte loader', 'joe-seo-diagnostic' ), 'default' => 'Référencement naturel · visibilité · appels' ),
			),
		),
		'hero'       => array(
			'title'       => __( '02 - Hero conversion', 'joe-seo-diagnostic' ),
			'description' => __( 'Promesse principale, preuve immédiate et CTA.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'trust_1' => array( 'label' => __( 'Badge preuve 1', 'joe-seo-diagnostic' ), 'default' => 'Cas réel Selfcity' ),
				'trust_2' => array( 'label' => __( 'Badge preuve 2', 'joe-seo-diagnostic' ), 'default' => 'Référencement naturel plomberie' ),
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'SEO plombier par Top-One-Position' ),
				'title' => array( 'label' => __( 'Titre H1', 'joe-seo-diagnostic' ), 'default' => 'Vos concurrents ne sont pas meilleurs. Ils sont plus visibles.', 'type' => 'textarea' ),
				'lead' => array( 'label' => __( 'Texte d’introduction', 'joe-seo-diagnostic' ), 'default' => 'Cédric Paul a accompagné Selfcity pour remonter sur Google quand un habitant tape simplement <strong>plombier + ville</strong>. Résultat à vérifier : Selfcity ressort 1er à Bordeaux et 2e à Toulouse.', 'type' => 'textarea', 'allow_html' => true ),
				'author_name' => array( 'label' => __( 'Nom expert', 'joe-seo-diagnostic' ), 'default' => 'Cédric Paul' ),
				'author_role' => array( 'label' => __( 'Rôle expert', 'joe-seo-diagnostic' ), 'default' => 'Dirigeant de Top-One-Position · SEO local · Acquisition de demandes' ),
				'cta_primary' => array( 'label' => __( 'CTA principal', 'joe-seo-diagnostic' ), 'default' => 'Je veux savoir où sort mon site' ),
				'cta_secondary' => array( 'label' => __( 'CTA secondaire', 'joe-seo-diagnostic' ), 'default' => 'Voir les preuves Selfcity' ),
				'search_label' => array( 'label' => __( 'Libellé recherche', 'joe-seo-diagnostic' ), 'default' => 'Recherche Google' ),
				'search_query' => array( 'label' => __( 'Recherche exemple', 'joe-seo-diagnostic' ), 'default' => 'plombier bordeaux' ),
				'before_label' => array( 'label' => __( 'Libellé avant', 'joe-seo-diagnostic' ), 'default' => 'Avant' ),
				'before_rank' => array( 'label' => __( 'Rang avant', 'joe-seo-diagnostic' ), 'default' => '16e' ),
				'before_text' => array( 'label' => __( 'Texte avant', 'joe-seo-diagnostic' ), 'default' => 'quasi invisible pour un client pressé' ),
				'after_label' => array( 'label' => __( 'Libellé après', 'joe-seo-diagnostic' ), 'default' => 'Après le travail SEO' ),
				'after_rank' => array( 'label' => __( 'Rang après', 'joe-seo-diagnostic' ), 'default' => '1er' ),
				'after_text' => array( 'label' => __( 'Texte après', 'joe-seo-diagnostic' ), 'default' => 'Selfcity sur Bordeaux' ),
				'city_bordeaux' => array( 'label' => __( 'Ville 1', 'joe-seo-diagnostic' ), 'default' => 'Bordeaux' ),
				'city_toulouse' => array( 'label' => __( 'Ville 2', 'joe-seo-diagnostic' ), 'default' => 'Toulouse' ),
				'toulouse_rank' => array( 'label' => __( 'Rang Toulouse', 'joe-seo-diagnostic' ), 'default' => '2e' ),
				'toulouse_query' => array( 'label' => __( 'Recherche Toulouse', 'joe-seo-diagnostic' ), 'default' => 'plombier toulouse' ),
				'phone' => array( 'label' => __( 'Signal appel', 'joe-seo-diagnostic' ), 'default' => 'Appel' ),
				'impact_label' => array( 'label' => __( 'Libellé impact', 'joe-seo-diagnostic' ), 'default' => 'Impact concret' ),
				'impact_text' => array( 'label' => __( 'Texte impact', 'joe-seo-diagnostic' ), 'default' => 'Le client voit votre entreprise au moment exact où il cherche un plombier.', 'type' => 'textarea' ),
			),
		),
		'selfcity'   => array(
			'title'       => __( '03 - Preuve Selfcity', 'joe-seo-diagnostic' ),
			'description' => __( 'Captures et preuve de visibilité locale Bordeaux / Toulouse.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Cas Selfcity' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Selfcity : de la 16e position aux premières places visibles.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Le travail de référencement naturel réalisé par Cédric Paul et Top-One-Position a permis à Selfcity de ressortir sur des recherches locales très concrètes : <strong>plombier bordeaux</strong> et <strong>plombier toulouse</strong>.', 'type' => 'textarea', 'allow_html' => true ),
				'proof_label' => array( 'label' => __( 'Libellé preuve', 'joe-seo-diagnostic' ), 'default' => 'Référencement naturel' ),
				'proof_title' => array( 'label' => __( 'Texte preuve principal', 'joe-seo-diagnostic' ), 'default' => 'Quand un client tape “plombier + ville”, il ne cherche pas une théorie SEO. Il cherche l’entreprise qu’il va appeler.', 'type' => 'textarea' ),
				'proof_note' => array( 'label' => __( 'Note vérification', 'joe-seo-diagnostic' ), 'default' => 'Voici deux preuves visuelles. Elles sont vérifiables directement sur Google, avec une réserve normale : les résultats peuvent varier selon la date, la géolocalisation et l’appareil utilisé.', 'type' => 'textarea' ),
				'start_position' => array( 'label' => __( 'Position départ', 'joe-seo-diagnostic' ), 'default' => 'Départ observé : autour de la 16e position' ),
				'end_position' => array( 'label' => __( 'Position arrivée', 'joe-seo-diagnostic' ), 'default' => 'Arrivée : top visible Google' ),
				'work_by' => array( 'label' => __( 'Libellé travail réalisé', 'joe-seo-diagnostic' ), 'default' => 'Travail réalisé par' ),
				'lever_label' => array( 'label' => __( 'Libellé levier', 'joe-seo-diagnostic' ), 'default' => 'Levier' ),
				'lever_details' => array( 'label' => __( 'Détails levier', 'joe-seo-diagnostic' ), 'default' => 'pages locales, contenu, autorité, conversion' ),
				'business_label' => array( 'label' => __( 'Libellé but business', 'joe-seo-diagnostic' ), 'default' => 'But business' ),
				'business_title' => array( 'label' => __( 'But business', 'joe-seo-diagnostic' ), 'default' => 'Être vu au moment du besoin' ),
				'business_text' => array( 'label' => __( 'Texte but business', 'joe-seo-diagnostic' ), 'default' => 'avant que le client appelle un concurrent' ),
				'bordeaux_rank_label' => array( 'label' => __( 'Titre Bordeaux', 'joe-seo-diagnostic' ), 'default' => '1er sur Bordeaux' ),
				'bordeaux_result' => array( 'label' => __( 'Résultat Bordeaux', 'joe-seo-diagnostic' ), 'default' => 'Selfcity ressort 1er' ),
				'bordeaux_story' => array( 'label' => __( 'Texte Bordeaux', 'joe-seo-diagnostic' ), 'default' => 'Un habitant a besoin d’un plombier sur Bordeaux. Il tape “plombier bordeaux” sur Google : Selfcity apparaît en première position. C’est exactement le type de visibilité qui peut déclencher un appel.', 'type' => 'textarea' ),
				'toulouse_rank_label' => array( 'label' => __( 'Titre Toulouse', 'joe-seo-diagnostic' ), 'default' => '2e sur Toulouse' ),
				'toulouse_result' => array( 'label' => __( 'Résultat Toulouse', 'joe-seo-diagnostic' ), 'default' => 'Selfcity ressort 2e' ),
				'toulouse_story' => array( 'label' => __( 'Texte Toulouse', 'joe-seo-diagnostic' ), 'default' => 'Un habitant a besoin d’un plombier sur Toulouse. Il tape “plombier toulouse” sur Google : Selfcity apparaît en deuxième position. La marque devient visible au moment où le besoin existe.', 'type' => 'textarea' ),
			),
		),
		'problem'    => array(
			'title'       => __( '04 - Problème invisible', 'joe-seo-diagnostic' ),
			'description' => __( 'Pourquoi les concurrents captent les appels.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Le vrai problème' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Vos concurrents ne gagnent pas toujours parce qu’ils sont meilleurs. Souvent, ils sont trouvés avant vous.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Plombier Visible transforme cette question en diagnostic simple : où votre site apparaît-il, où disparaît-il, et quelles villes peuvent devenir des sources d’appels ?', 'type' => 'textarea' ),
				'flow_1' => array( 'label' => __( 'Parcours 1', 'joe-seo-diagnostic' ), 'default' => 'Recherche Google' ),
				'flow_2' => array( 'label' => __( 'Parcours 2', 'joe-seo-diagnostic' ), 'default' => 'Résultat visible' ),
				'flow_3' => array( 'label' => __( 'Parcours 3', 'joe-seo-diagnostic' ), 'default' => 'Appel ou demande' ),
				'card_1_label' => array( 'label' => __( 'Carte 1 - label', 'joe-seo-diagnostic' ), 'default' => 'Recherche' ),
				'card_1_title' => array( 'label' => __( 'Carte 1 - titre', 'joe-seo-diagnostic' ), 'default' => 'Le client ne cherche pas longtemps.' ),
				'card_1_text' => array( 'label' => __( 'Carte 1 - texte', 'joe-seo-diagnostic' ), 'default' => 'Quand il tape “plombier + ville”, il clique vite sur l’entreprise visible, claire et rassurante.', 'type' => 'textarea' ),
				'card_1_impact' => array( 'label' => __( 'Carte 1 - impact', 'joe-seo-diagnostic' ), 'default' => 'Décision rapide' ),
				'card_2_label' => array( 'label' => __( 'Carte 2 - label', 'joe-seo-diagnostic' ), 'default' => 'Concurrence' ),
				'card_2_title' => array( 'label' => __( 'Carte 2 - titre', 'joe-seo-diagnostic' ), 'default' => 'Le concurrent visible prend la place.' ),
				'card_2_text' => array( 'label' => __( 'Carte 2 - texte', 'joe-seo-diagnostic' ), 'default' => 'Même avec une bonne équipe terrain, une entreprise absente des bons résultats Google laisse passer des appels.', 'type' => 'textarea' ),
				'card_2_impact' => array( 'label' => __( 'Carte 2 - impact', 'joe-seo-diagnostic' ), 'default' => 'Appels captés ailleurs' ),
				'card_3_label' => array( 'label' => __( 'Carte 3 - label', 'joe-seo-diagnostic' ), 'default' => 'Mesure' ),
				'card_3_title' => array( 'label' => __( 'Carte 3 - titre', 'joe-seo-diagnostic' ), 'default' => 'Les pertes restent invisibles.' ),
				'card_3_text' => array( 'label' => __( 'Carte 3 - texte', 'joe-seo-diagnostic' ), 'default' => 'Sans suivi des requêtes, des villes et des demandes, on ne voit pas combien de contacts le site pourrait générer.', 'type' => 'textarea' ),
				'card_3_impact' => array( 'label' => __( 'Carte 3 - impact', 'joe-seo-diagnostic' ), 'default' => 'Potentiel non exploité' ),
			),
		),
		'diagnostic' => array(
			'title'       => __( '05 - Lecture SEO concrète', 'joe-seo-diagnostic' ),
			'description' => __( 'Ce que le diagnostic analyse avant de recommander une action.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Lecture concrète' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Une lecture simple pour savoir si votre site peut devenir une source de demandes.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Pas de faux calculateur. On regarde la réalité : visibilité Google, villes ciblées, confiance, appels et demandes de rendez-vous.', 'type' => 'textarea' ),
				'check_1_title' => array( 'label' => __( 'Point 1 - titre', 'joe-seo-diagnostic' ), 'default' => 'Où sort votre site quand on tape plombier + ville ?' ),
				'check_1_text' => array( 'label' => __( 'Point 1 - texte', 'joe-seo-diagnostic' ), 'default' => 'On regarde les recherches que vos clients font vraiment, puis les villes où votre entreprise peut devenir visible.', 'type' => 'textarea' ),
				'check_2_title' => array( 'label' => __( 'Point 2 - titre', 'joe-seo-diagnostic' ), 'default' => 'Votre site donne-t-il envie d’appeler ?' ),
				'check_2_text' => array( 'label' => __( 'Point 2 - texte', 'joe-seo-diagnostic' ), 'default' => 'Un bon référencement attire. Une bonne page rassure, explique vite et pousse naturellement vers le contact.', 'type' => 'textarea' ),
				'check_3_title' => array( 'label' => __( 'Point 3 - titre', 'joe-seo-diagnostic' ), 'default' => 'Faut-il améliorer le site ou créer une base neuve ?' ),
				'check_3_text' => array( 'label' => __( 'Point 3 - texte', 'joe-seo-diagnostic' ), 'default' => 'Le diagnostic sert à décider proprement : corriger l’existant, créer des pages locales, ou bâtir un site pensé SEO dès le départ.', 'type' => 'textarea' ),
				'result_title' => array( 'label' => __( 'Résultat - titre', 'joe-seo-diagnostic' ), 'default' => 'Ce que vous devez obtenir' ),
				'result_text' => array( 'label' => __( 'Résultat - texte', 'joe-seo-diagnostic' ), 'default' => 'Une réponse claire : pourquoi le site ne sort pas assez, quelles pages créer ou renforcer, et comment transformer la visibilité en contacts.', 'type' => 'textarea' ),
				'result_cta' => array( 'label' => __( 'Résultat - bouton', 'joe-seo-diagnostic' ), 'default' => 'Demander cette lecture' ),
			),
		),
		'method'     => array(
			'title'       => __( '06 - Méthode Top-One-Position', 'joe-seo-diagnostic' ),
			'description' => __( 'Méthode de transformation Google vers demandes.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Méthode Top-One-Position' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Une méthode faite pour transformer une recherche Google en demande réelle.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Cédric Paul ne vend pas du jargon. Il construit une trajectoire lisible : être trouvé, être compris, être contacté.', 'type' => 'textarea' ),
				'board_label' => array( 'label' => __( 'Tableau - label', 'joe-seo-diagnostic' ), 'default' => 'Référencement naturel' ),
				'board_title' => array( 'label' => __( 'Tableau - titre', 'joe-seo-diagnostic' ), 'default' => 'De la ville ciblée à l’appel entrant.' ),
				'board_text' => array( 'label' => __( 'Tableau - texte', 'joe-seo-diagnostic' ), 'default' => 'Chaque étape doit servir une chose : faire apparaître l’entreprise au bon endroit, puis donner envie de la contacter.', 'type' => 'textarea' ),
				'step_1_title' => array( 'label' => __( 'Étape 1 - titre', 'joe-seo-diagnostic' ), 'default' => 'Voir la bataille' ),
				'step_1_text' => array( 'label' => __( 'Étape 1 - texte', 'joe-seo-diagnostic' ), 'default' => 'Identifier les villes, les requêtes Google et les concurrents déjà visibles.', 'type' => 'textarea' ),
				'step_2_title' => array( 'label' => __( 'Étape 2 - titre', 'joe-seo-diagnostic' ), 'default' => 'Construire les portes d’entrée' ),
				'step_2_text' => array( 'label' => __( 'Étape 2 - texte', 'joe-seo-diagnostic' ), 'default' => 'Créer ou renforcer les pages locales qui répondent aux recherches des habitants.', 'type' => 'textarea' ),
				'step_3_title' => array( 'label' => __( 'Étape 3 - titre', 'joe-seo-diagnostic' ), 'default' => 'Donner confiance' ),
				'step_3_text' => array( 'label' => __( 'Étape 3 - texte', 'joe-seo-diagnostic' ), 'default' => 'Améliorer le contenu, les preuves, les liens et les signaux qui rassurent Google et le client.', 'type' => 'textarea' ),
				'step_4_title' => array( 'label' => __( 'Étape 4 - titre', 'joe-seo-diagnostic' ), 'default' => 'Déclencher le contact' ),
				'step_4_text' => array( 'label' => __( 'Étape 4 - texte', 'joe-seo-diagnostic' ), 'default' => 'Rendre l’appel, le devis ou la demande de rendez-vous évident sur chaque page importante.', 'type' => 'textarea' ),
			),
		),
		'about'      => array(
			'title'       => __( '07 - Cédric Paul + Top-One-Position', 'joe-seo-diagnostic' ),
			'description' => __( 'Autorité, agence et signature de marque.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Qui pilote le diagnostic' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Une lecture SEO menée par quelqu’un qui regarde d’abord le business.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Cédric Paul et Top-One-Position accompagnent les entreprises qui veulent être trouvées, comprises et contactées au moment où le client cherche.', 'type' => 'textarea' ),
				'pilot_label' => array( 'label' => __( 'Portrait - label', 'joe-seo-diagnostic' ), 'default' => 'pilotage' ),
				'pilot_value' => array( 'label' => __( 'Portrait - valeur', 'joe-seo-diagnostic' ), 'default' => 'SEO local' ),
				'goal_label' => array( 'label' => __( 'Objectif - label', 'joe-seo-diagnostic' ), 'default' => 'Objectif' ),
				'goal_value' => array( 'label' => __( 'Objectif - valeur', 'joe-seo-diagnostic' ), 'default' => 'demandes qualifiées' ),
				'cedric_title' => array( 'label' => __( 'Titre Cédric', 'joe-seo-diagnostic' ), 'default' => 'Dirigeant de Top-One-Position' ),
				'cedric_text' => array( 'label' => __( 'Texte Cédric', 'joe-seo-diagnostic' ), 'default' => 'Il traduit les données SEO en décisions simples : quelles villes viser, quelles pages créer, quels freins lever, et comment faire du site une vraie source de contacts.', 'type' => 'textarea' ),
				'agency_title' => array( 'label' => __( 'Titre agence', 'joe-seo-diagnostic' ), 'default' => 'Un accompagnement pour les plombiers qui veulent que Google devienne un canal commercial.', 'type' => 'textarea' ),
				'agency_text' => array( 'label' => __( 'Texte agence', 'joe-seo-diagnostic' ), 'default' => 'Le travail ne consiste pas à rendre un site “joli”. Il consiste à le rendre visible sur les bonnes recherches, crédible au bon moment, et suffisamment clair pour déclencher un appel ou une demande.', 'type' => 'textarea' ),
				'focus_1_title' => array( 'label' => __( 'Expertise 1 - titre', 'joe-seo-diagnostic' ), 'default' => 'Référencement local' ),
				'focus_1_text' => array( 'label' => __( 'Expertise 1 - texte', 'joe-seo-diagnostic' ), 'default' => 'sortir sur les recherches ville par ville' ),
				'focus_2_title' => array( 'label' => __( 'Expertise 2 - titre', 'joe-seo-diagnostic' ), 'default' => 'Pages utiles' ),
				'focus_2_text' => array( 'label' => __( 'Expertise 2 - texte', 'joe-seo-diagnostic' ), 'default' => 'répondre aux besoins réels des habitants' ),
				'focus_3_title' => array( 'label' => __( 'Expertise 3 - titre', 'joe-seo-diagnostic' ), 'default' => 'Conversion' ),
				'focus_3_text' => array( 'label' => __( 'Expertise 3 - texte', 'joe-seo-diagnostic' ), 'default' => 'rendre le contact évident et rassurant' ),
				'logo_label' => array( 'label' => __( 'Libellé logo', 'joe-seo-diagnostic' ), 'default' => 'Signature agence' ),
			),
		),
		'form'       => array(
			'title'       => __( '08 - Formulaire diagnostic', 'joe-seo-diagnostic' ),
			'description' => __( 'Formulaire de demande envoyé par SMTP.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Passer à l’action' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Recevoir une première lecture SEO de votre site de plomberie.', 'type' => 'textarea' ),
				'intro' => array( 'label' => __( 'Introduction', 'joe-seo-diagnostic' ), 'default' => 'Vous avez déjà un site, ou vous voulez créer un site pensé pour Google dès le départ ? Envoyez votre ville, votre objectif et votre situation. Top-One-Position vous indique les premiers leviers à regarder.', 'type' => 'textarea' ),
				'promise_title' => array( 'label' => __( 'Promesse - titre', 'joe-seo-diagnostic' ), 'default' => 'Ce que le diagnostic doit clarifier' ),
				'promise_1' => array( 'label' => __( 'Promesse 1', 'joe-seo-diagnostic' ), 'default' => 'où vous êtes visible aujourd’hui' ),
				'promise_2' => array( 'label' => __( 'Promesse 2', 'joe-seo-diagnostic' ), 'default' => 'quelles villes peuvent générer des demandes' ),
				'promise_3' => array( 'label' => __( 'Promesse 3', 'joe-seo-diagnostic' ), 'default' => 'si le site inspire assez confiance pour déclencher le contact' ),
				'benefit_1' => array( 'label' => __( 'Bénéfice 1', 'joe-seo-diagnostic' ), 'default' => 'Visibilité Google actuelle' ),
				'benefit_2' => array( 'label' => __( 'Bénéfice 2', 'joe-seo-diagnostic' ), 'default' => 'Pages locales à créer ou renforcer' ),
				'benefit_3' => array( 'label' => __( 'Bénéfice 3', 'joe-seo-diagnostic' ), 'default' => 'Freins à l’appel ou à la demande' ),
				'status_label' => array( 'label' => __( 'Formulaire - label', 'joe-seo-diagnostic' ), 'default' => 'Diagnostic local' ),
				'status_text' => array( 'label' => __( 'Formulaire - texte', 'joe-seo-diagnostic' ), 'default' => 'Réponse humaine, pas audit automatique.' ),
				'label_name' => array( 'label' => __( 'Champ Nom', 'joe-seo-diagnostic' ), 'default' => 'Nom' ),
				'label_company' => array( 'label' => __( 'Champ Entreprise', 'joe-seo-diagnostic' ), 'default' => 'Entreprise' ),
				'label_city' => array( 'label' => __( 'Champ Ville', 'joe-seo-diagnostic' ), 'default' => 'Ville principale' ),
				'label_website' => array( 'label' => __( 'Champ Site web', 'joe-seo-diagnostic' ), 'default' => 'Site web' ),
				'label_phone' => array( 'label' => __( 'Champ Téléphone', 'joe-seo-diagnostic' ), 'default' => 'Téléphone' ),
				'label_email' => array( 'label' => __( 'Champ Email', 'joe-seo-diagnostic' ), 'default' => 'Email' ),
				'label_goal' => array( 'label' => __( 'Champ Objectif', 'joe-seo-diagnostic' ), 'default' => 'Objectif principal' ),
				'label_message' => array( 'label' => __( 'Champ Message', 'joe-seo-diagnostic' ), 'default' => 'Message' ),
				'option_1' => array( 'label' => __( 'Option 1', 'joe-seo-diagnostic' ), 'default' => 'Améliorer mon site actuel' ),
				'option_2' => array( 'label' => __( 'Option 2', 'joe-seo-diagnostic' ), 'default' => 'Créer un site référencé' ),
				'option_3' => array( 'label' => __( 'Option 3', 'joe-seo-diagnostic' ), 'default' => 'Obtenir plus d’appels' ),
				'option_4' => array( 'label' => __( 'Option 4', 'joe-seo-diagnostic' ), 'default' => 'Obtenir plus de devis' ),
				'option_5' => array( 'label' => __( 'Option 5', 'joe-seo-diagnostic' ), 'default' => 'Développer plusieurs villes' ),
				'option_6' => array( 'label' => __( 'Option 6', 'joe-seo-diagnostic' ), 'default' => 'Comprendre pourquoi mon site ne sort pas sur Google' ),
				'message_placeholder' => array( 'label' => __( 'Placeholder message', 'joe-seo-diagnostic' ), 'default' => 'Ville ciblée, situation actuelle, concurrence, objectif...' ),
				'button' => array( 'label' => __( 'Bouton formulaire', 'joe-seo-diagnostic' ), 'default' => 'Demander ma lecture SEO' ),
				'note_default' => array( 'label' => __( 'Note par défaut', 'joe-seo-diagnostic' ), 'default' => 'Votre demande sera envoyée à l’équipe Top-One-Position.' ),
				'note_success' => array( 'label' => __( 'Note succès', 'joe-seo-diagnostic' ), 'default' => 'Votre demande a bien été envoyée. Top-One-Position peut maintenant la traiter.' ),
				'note_error' => array( 'label' => __( 'Note erreur', 'joe-seo-diagnostic' ), 'default' => 'L’envoi n’a pas abouti. Vérifiez les champs ou la configuration SMTP.' ),
			),
		),
		'final-cta'  => array(
			'title'       => __( '09 - CTA final', 'joe-seo-diagnostic' ),
			'description' => __( 'Dernière incitation à demander la lecture SEO.', 'joe-seo-diagnostic' ),
			'fields'      => array(
				'eyebrow' => array( 'label' => __( 'Sur-titre', 'joe-seo-diagnostic' ), 'default' => 'Décision simple' ),
				'title' => array( 'label' => __( 'Titre', 'joe-seo-diagnostic' ), 'default' => 'Votre prochain client ne vous attend pas. Il choisit l’entreprise visible.', 'type' => 'textarea' ),
				'text' => array( 'label' => __( 'Texte', 'joe-seo-diagnostic' ), 'default' => 'Si votre site peut mieux ressortir sur Google, chaque ville stratégique peut devenir une nouvelle porte d’entrée commerciale.', 'type' => 'textarea' ),
				'button_1' => array( 'label' => __( 'Bouton principal', 'joe-seo-diagnostic' ), 'default' => 'Demander le bilan' ),
				'button_2' => array( 'label' => __( 'Bouton secondaire', 'joe-seo-diagnostic' ), 'default' => 'Revoir la preuve Selfcity' ),
			),
		),
	);
}

function joe_seo_diagnostic_apply_section_overrides( string $html, string $section, array $content ): string {
	$sections = joe_seo_diagnostic_editable_sections();

	if ( ! isset( $sections[ $section ]['fields'] ) || empty( $content ) ) {
		return $html;
	}

	foreach ( $sections[ $section ]['fields'] as $field_key => $field ) {
		$default = $field['default'] ?? '';

		if ( '' === $default || ! isset( $content[ $field_key ] ) || '' === trim( (string) $content[ $field_key ] ) ) {
			continue;
		}

		$value = (string) $content[ $field_key ];

		if ( $value === $default ) {
			continue;
		}

		$replacement = ! empty( $field['allow_html'] ) ? wp_kses_post( $value ) : esc_html( $value );

		$html = str_replace( esc_html( $default ), $replacement, $html );
		$html = str_replace( esc_attr( $default ), esc_attr( wp_strip_all_tags( $value ) ), $html );
		$html = str_replace( $default, $replacement, $html );
	}

	return $html;
}

function joe_seo_diagnostic_render_section( string $section, array $attributes = array() ): string {
	if ( ! array_key_exists( $section, joe_seo_diagnostic_sections() ) ) {
		return '';
	}

	ob_start();
	get_template_part( 'template-parts/section', $section );

	$html    = (string) ob_get_clean();
	$content = isset( $attributes['content'] ) && is_array( $attributes['content'] ) ? $attributes['content'] : array();

	return joe_seo_diagnostic_apply_section_overrides( $html, $section, $content );
}

function joe_seo_diagnostic_render_default_sections(): void {
	foreach ( array_keys( joe_seo_diagnostic_sections() ) as $section ) {
		echo joe_seo_diagnostic_render_section( $section ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

function joe_seo_diagnostic_register_blocks(): void {
	wp_register_script(
		'joe-seo-diagnostic-editor-blocks',
		get_theme_file_uri( 'assets/js/editor-blocks.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-i18n', 'wp-block-editor', 'wp-components' ),
		joe_seo_diagnostic_asset_version( 'assets/js/editor-blocks.js' ),
		true
	);

	wp_add_inline_script(
		'joe-seo-diagnostic-editor-blocks',
		'window.joeSeoDiagnosticSections = ' . wp_json_encode( joe_seo_diagnostic_editable_sections() ) . ';',
		'before'
	);

	wp_register_style(
		'joe-seo-diagnostic-editor-blocks',
		get_theme_file_uri( 'assets/css/editor-blocks.css' ),
		array(),
		joe_seo_diagnostic_asset_version( 'assets/css/editor-blocks.css' )
	);

	foreach ( joe_seo_diagnostic_sections() as $section => $settings ) {
		register_block_type(
			'joe-seo/' . $section,
			array(
				'api_version'     => 2,
				'title'           => $settings['title'],
				'description'     => $settings['description'],
				'category'        => 'joe-seo-diagnostic',
				'icon'            => 'chart-line',
				'attributes'      => array(
					'content' => array(
						'type'    => 'object',
						'default' => array(),
					),
				),
				'editor_script'   => 'joe-seo-diagnostic-editor-blocks',
				'editor_style'    => 'joe-seo-diagnostic-editor-blocks',
				'render_callback' => static function ( array $attributes = array() ) use ( $section ): string {
					return joe_seo_diagnostic_render_section( $section, $attributes );
				},
			)
		);
	}
}
add_action( 'init', 'joe_seo_diagnostic_register_blocks' );

function joe_seo_diagnostic_block_category( array $categories ): array {
	return array_merge(
		array(
			array(
				'slug'  => 'joe-seo-diagnostic',
				'title' => __( 'Plombier Visible', 'joe-seo-diagnostic' ),
				'icon'  => 'chart-line',
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'joe_seo_diagnostic_block_category' );

function joe_seo_diagnostic_theme_texts(): array {
	return array(
		'brand_name'      => array(
			'label'   => __( 'Nom affiché dans le header', 'joe-seo-diagnostic' ),
			'default' => 'Plombier Visible',
		),
		'brand_subtitle'  => array(
			'label'   => __( 'Sous-titre header', 'joe-seo-diagnostic' ),
			'default' => 'SEO plomberie',
		),
		'header_cta'      => array(
			'label'   => __( 'Bouton header', 'joe-seo-diagnostic' ),
			'default' => 'Tester ma visibilité',
		),
		'footer_text'     => array(
			'label'   => __( 'Texte footer', 'joe-seo-diagnostic' ),
			'default' => 'SEO plomberie par Top-One-Position. Un diagnostic clair pour savoir comment rendre un site plus visible, plus crédible et plus générateur de demandes.',
		),
		'footer_cta'      => array(
			'label'   => __( 'Bouton footer', 'joe-seo-diagnostic' ),
			'default' => 'Demander une lecture SEO',
		),
		'footer_contact'  => array(
			'label'   => __( 'Adresse de contact footer', 'joe-seo-diagnostic' ),
			'default' => 'contact.joe_plombier.fr',
		),
		'copyright_name'  => array(
			'label'   => __( 'Nom copyright', 'joe-seo-diagnostic' ),
			'default' => 'Plombier Visible',
		),
	);
}

function joe_seo_diagnostic_theme_text( string $key ): string {
	$texts = joe_seo_diagnostic_theme_texts();

	if ( ! isset( $texts[ $key ] ) ) {
		return '';
	}

	return (string) get_theme_mod( 'joe_seo_' . $key, $texts[ $key ]['default'] );
}

function joe_seo_diagnostic_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'joe_seo_theme_texts',
		array(
			'title'       => __( 'Plombier Visible - textes globaux', 'joe-seo-diagnostic' ),
			'description' => __( 'Textes du header et du footer. Les sections de page se modifient directement dans Gutenberg.', 'joe-seo-diagnostic' ),
			'priority'    => 35,
		)
	);

	foreach ( joe_seo_diagnostic_theme_texts() as $key => $setting ) {
		$wp_customize->add_setting(
			'joe_seo_' . $key,
			array(
				'default'           => $setting['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'joe_seo_' . $key,
			array(
				'label'   => $setting['label'],
				'section' => 'joe_seo_theme_texts',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'joe_seo_diagnostic_customize_register' );

function joe_seo_diagnostic_handle_lead(): void {
	if (
		! isset( $_POST['joe_seo_diagnostic_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['joe_seo_diagnostic_nonce'] ) ), 'joe_seo_diagnostic_lead' )
	) {
		wp_safe_redirect( add_query_arg( 'lead', 'error', home_url( '/#audit' ) ) );
		exit;
	}

	$fields = array(
		'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'company' => isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '',
		'city'    => isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '',
		'website' => isset( $_POST['website'] ) ? esc_url_raw( wp_unslash( $_POST['website'] ) ) : '',
		'phone'   => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'email'   => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'goal'    => isset( $_POST['goal'] ) ? sanitize_text_field( wp_unslash( $_POST['goal'] ) ) : '',
		'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
	);

	if ( empty( $fields['name'] ) || empty( $fields['email'] ) || ! is_email( $fields['email'] ) ) {
		wp_safe_redirect( add_query_arg( 'lead', 'error', home_url( '/#audit' ) ) );
		exit;
	}

	$to      = 'hello@mpc.contact';
	$subject = sprintf( 'Demande diagnostic SEO plomberie - %s', $fields['company'] ? $fields['company'] : $fields['name'] );
	$body    = implode(
		"\n",
		array(
			'Nouvelle demande depuis Plombier Visible',
			'',
			'Nom : ' . $fields['name'],
			'Entreprise : ' . $fields['company'],
			'Ville principale : ' . $fields['city'],
			'Site web : ' . $fields['website'],
			'Téléphone : ' . $fields['phone'],
			'Email : ' . $fields['email'],
			'Objectif principal : ' . $fields['goal'],
			'',
			'Message :',
			$fields['message'],
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $fields['name'] . ' <' . $fields['email'] . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'lead', $sent ? 'sent' : 'error', home_url( '/#audit' ) ) );
	exit;
}
add_action( 'admin_post_joe_seo_diagnostic_lead', 'joe_seo_diagnostic_handle_lead' );
add_action( 'admin_post_nopriv_joe_seo_diagnostic_lead', 'joe_seo_diagnostic_handle_lead' );
