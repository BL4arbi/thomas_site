<?php
/**
 * Réglages modifiables sans code : Apparence > Personnaliser > TD Motors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'customize_register', function ( $wp_customize ) {

	$wp_customize->add_section( 'tdm_hero', array(
		'title'    => 'TD Motors : section vidéo',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'tdm_hero_video', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'tdm_hero_video', array(
		'label'     => 'Vidéo de fond (MP4, courte et légère)',
		'section'   => 'tdm_hero',
		'mime_type' => 'video',
	) ) );

	$wp_customize->add_setting( 'tdm_hero_video_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'tdm_hero_video_url', array(
		'label'       => 'Ou URL directe d\'une vidéo MP4',
		'section'     => 'tdm_hero',
		'type'        => 'url',
	) );

	$texts = array(
		'tdm_hero_titre'    => array( 'Titre principal', 'Votre véhicule importé, sans prise de tête.' ),
		'tdm_hero_soustitre'=> array( 'Sous-titre', 'Recherche, achat, transport et homologation : on s\'occupe de tout.' ),
		'tdm_hero_cta'      => array( 'Texte du bouton', 'Faire une demande' ),
	);
	foreach ( $texts as $id => $conf ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $conf[1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $conf[0],
			'section' => 'tdm_hero',
			'type'    => 'text',
		) );
	}
} );

/* Retourne l'URL de la vidéo de fond (fichier de la médiathèque en priorité) */
function tdm_hero_video_src() {
	$id = (int) get_theme_mod( 'tdm_hero_video' );
	if ( $id ) {
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			return $url;
		}
	}
	return get_theme_mod( 'tdm_hero_video_url', '' );
}
