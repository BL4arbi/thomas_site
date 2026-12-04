<?php
/**
 * Types de contenu : véhicules importés (gérés dans l'admin) + demandes de contact (privées)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {

	// Véhicules importés : affichés sur la page d'accueil
	register_post_type( 'td_vehicule', array(
		'labels'        => array(
			'name'          => 'Véhicules',
			'singular_name' => 'Véhicule',
			'add_new_item'  => 'Ajouter un véhicule',
			'edit_item'     => 'Modifier le véhicule',
			'menu_name'     => 'Véhicules',
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_menu'  => 'tdm-dashboard',
		'supports'      => array( 'title', 'thumbnail', 'excerpt' ),
		'menu_icon'     => 'dashicons-car',
	) );

	// Demandes du formulaire : jamais publiques, gérées dans le tableau de bord
	register_post_type( 'td_demande', array(
		'labels'       => array(
			'name'          => 'Demandes',
			'singular_name' => 'Demande',
		),
		'public'       => false,
		'show_ui'      => false,
		'supports'     => array( 'title' ),
	) );
} );

/* ---------- Champs véhicule (prix, année, km, pays) ---------- */
function tdm_vehicule_fields() {
	return array(
		'annee' => 'Année',
		'km'    => 'Kilométrage',
		'prix'  => 'Prix (€)',
		'pays'  => "Pays d'origine",
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'tdm_vehicule_infos', 'Infos véhicule', 'tdm_vehicule_metabox', 'td_vehicule', 'normal', 'high' );
} );

function tdm_vehicule_metabox( $post ) {
	wp_nonce_field( 'tdm_vehicule_save', 'tdm_vehicule_nonce' );
	echo '<table class="form-table">';
	foreach ( tdm_vehicule_fields() as $key => $label ) {
		$val = get_post_meta( $post->ID, '_tdm_' . $key, true );
		printf(
			'<tr><th><label for="tdm_%1$s">%2$s</label></th><td><input type="text" id="tdm_%1$s" name="tdm_%1$s" value="%3$s" class="regular-text"></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $val )
		);
	}
	echo '</table><p>L\'image mise en avant sert de photo, l\'extrait de description courte.</p>';
}

add_action( 'save_post_td_vehicule', function ( $post_id ) {
	if ( ! isset( $_POST['tdm_vehicule_nonce'] ) || ! wp_verify_nonce( $_POST['tdm_vehicule_nonce'], 'tdm_vehicule_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( tdm_vehicule_fields() ) as $key ) {
		if ( isset( $_POST[ 'tdm_' . $key ] ) ) {
			update_post_meta( $post_id, '_tdm_' . $key, sanitize_text_field( wp_unslash( $_POST[ 'tdm_' . $key ] ) ) );
		}
	}
} );
