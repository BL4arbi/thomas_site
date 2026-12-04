<?php
/**
 * Formulaire de contact : enregistre chaque demande en base + mail de notification
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tdm_demande_statuts() {
	return array(
		'nouveau'  => 'Nouveau',
		'en_cours' => 'En cours',
		'traite'   => 'Traité',
	);
}

add_action( 'admin_post_nopriv_tdm_contact', 'tdm_handle_contact' );
add_action( 'admin_post_tdm_contact', 'tdm_handle_contact' );

function tdm_handle_contact() {
	$redirect = home_url( '/#demande' );

	if ( ! isset( $_POST['tdm_nonce'] ) || ! wp_verify_nonce( $_POST['tdm_nonce'], 'tdm_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'envoi', 'erreur', $redirect ) );
		exit;
	}

	// Pot de miel anti-spam : champ caché que seuls les robots remplissent
	if ( ! empty( $_POST['site_web'] ) ) {
		wp_safe_redirect( add_query_arg( 'envoi', 'ok', $redirect ) );
		exit;
	}

	$nom     = sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$tel     = sanitize_text_field( wp_unslash( $_POST['tel'] ?? '' ) );
	$modele  = sanitize_text_field( wp_unslash( $_POST['modele'] ?? '' ) );
	$budget  = sanitize_text_field( wp_unslash( $_POST['budget'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( '' === $nom || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'envoi', 'invalide', $redirect ) );
		exit;
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'td_demande',
		'post_status' => 'private',
		'post_title'  => $nom . ( $modele ? ' - ' . $modele : '' ),
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_safe_redirect( add_query_arg( 'envoi', 'erreur', $redirect ) );
		exit;
	}

	update_post_meta( $post_id, '_tdm_nom', $nom );
	update_post_meta( $post_id, '_tdm_email', $email );
	update_post_meta( $post_id, '_tdm_tel', $tel );
	update_post_meta( $post_id, '_tdm_modele', $modele );
	update_post_meta( $post_id, '_tdm_budget', $budget );
	update_post_meta( $post_id, '_tdm_message', $message );
	update_post_meta( $post_id, '_tdm_statut', 'nouveau' );

	// Notification par mail à l'adresse admin du site
	$body = "Nouvelle demande sur le site :\n\n"
		. "Nom : $nom\nEmail : $email\nTéléphone : $tel\nModèle : $modele\nBudget : $budget\n\n$message\n\n"
		. 'Voir dans le tableau de bord : ' . admin_url( 'admin.php?page=tdm-dashboard' );
	wp_mail( get_option( 'admin_email' ), 'Nouvelle demande TD Motors : ' . $nom, $body, array( 'Reply-To: ' . $nom . ' <' . $email . '>' ) );

	wp_safe_redirect( add_query_arg( 'envoi', 'ok', $redirect ) );
	exit;
}
