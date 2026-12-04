<?php
/**
 * Tableau de bord admin "TD Motors" dans wp-admin :
 * stats, liste des demandes, changement de statut, suppression
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	add_menu_page(
		'TD Motors',
		'TD Motors',
		'edit_posts',
		'tdm-dashboard',
		'tdm_render_dashboard',
		'dashicons-dashboard',
		2
	);
	add_submenu_page( 'tdm-dashboard', 'Tableau de bord', 'Tableau de bord', 'edit_posts', 'tdm-dashboard', 'tdm_render_dashboard' );
} );

/* Badge avec le nombre de nouvelles demandes dans le menu */
add_action( 'admin_menu', function () {
	global $menu;
	$count = tdm_count_demandes( 'nouveau' );
	if ( ! $count ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( 'tdm-dashboard' === $item[2] ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod">' . (int) $count . '</span>';
		}
	}
}, 99 );

function tdm_count_demandes( $statut = '' ) {
	$args = array(
		'post_type'      => 'td_demande',
		'post_status'    => 'private',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	);
	if ( $statut ) {
		$args['meta_key']   = '_tdm_statut';
		$args['meta_value'] = $statut;
	}
	return count( get_posts( $args ) );
}

/* ---------- Actions (statut / suppression) ---------- */
add_action( 'admin_post_tdm_demande_action', function () {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'Accès refusé' );
	}
	$id = absint( $_POST['demande_id'] ?? 0 );
	check_admin_referer( 'tdm_demande_' . $id );

	if ( $id && 'td_demande' === get_post_type( $id ) ) {
		$do = sanitize_key( $_POST['do'] ?? '' );
		if ( 'delete' === $do ) {
			wp_delete_post( $id, true );
		} elseif ( 'statut' === $do ) {
			$statut = sanitize_key( $_POST['statut'] ?? '' );
			if ( array_key_exists( $statut, tdm_demande_statuts() ) ) {
				update_post_meta( $id, '_tdm_statut', $statut );
			}
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=tdm-dashboard&maj=1' ) );
	exit;
} );

/* ---------- Styles admin ---------- */
add_action( 'admin_head', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'toplevel_page_tdm-dashboard' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.tdm-wrap { max-width: 1200px; }
		.tdm-head { display:flex; align-items:center; justify-content:space-between; border-bottom:4px solid #1f23f4; padding-bottom:12px; margin:20px 0 24px; }
		.tdm-head h1 { font-size:28px; font-weight:900; letter-spacing:.02em; margin:0; }
		.tdm-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:28px; }
		.tdm-card { background:#000; color:#fff; padding:20px; border-left:6px solid #1f23f4; }
		.tdm-card .n { font-size:40px; font-weight:900; line-height:1; }
		.tdm-card .l { text-transform:uppercase; font-size:12px; letter-spacing:.08em; opacity:.8; margin-top:6px; }
		.tdm-card.blue { background:#1f23f4; border-left-color:#000; }
		.tdm-table { width:100%; border-collapse:collapse; background:#fff; }
		.tdm-table th { background:#000; color:#fff; text-align:left; padding:10px; font-size:12px; text-transform:uppercase; letter-spacing:.06em; }
		.tdm-table td { padding:10px; border-bottom:1px solid #e5e5e5; vertical-align:top; }
		.tdm-badge { display:inline-block; padding:3px 8px; font-size:11px; font-weight:700; text-transform:uppercase; }
		.tdm-badge.nouveau { background:#1f23f4; color:#fff; }
		.tdm-badge.en_cours { background:#000; color:#fff; }
		.tdm-badge.traite { background:#e6e6e6; color:#333; }
		.tdm-table details summary { cursor:pointer; color:#1f23f4; font-weight:600; }
		.tdm-table details p { white-space:pre-wrap; margin:8px 0 0; max-width:420px; }
		.tdm-actions form { display:inline-flex; gap:4px; margin:0 4px 4px 0; }
		.tdm-empty { background:#fff; padding:40px; text-align:center; border:2px dashed #ccc; }
	</style>
	<?php
} );

/* ---------- Rendu de la page ---------- */
function tdm_render_dashboard() {
	$statuts  = tdm_demande_statuts();
	$filtre   = sanitize_key( $_GET['statut'] ?? '' );
	$args     = array(
		'post_type'      => 'td_demande',
		'post_status'    => 'private',
		'posts_per_page' => 50,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $filtre && isset( $statuts[ $filtre ] ) ) {
		$args['meta_key']   = '_tdm_statut';
		$args['meta_value'] = $filtre;
	}
	$demandes   = get_posts( $args );
	$nb_vehic   = (int) wp_count_posts( 'td_vehicule' )->publish;
	?>
	<div class="wrap tdm-wrap">
		<div class="tdm-head">
			<h1>TD MOTORS · Tableau de bord</h1>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=td_vehicule' ) ); ?>">+ Ajouter un véhicule</a>
		</div>

		<?php if ( isset( $_GET['maj'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Mis à jour.</p></div>
		<?php endif; ?>

		<div class="tdm-cards">
			<div class="tdm-card blue"><div class="n"><?php echo (int) tdm_count_demandes( 'nouveau' ); ?></div><div class="l">Nouvelles demandes</div></div>
			<div class="tdm-card"><div class="n"><?php echo (int) tdm_count_demandes( 'en_cours' ); ?></div><div class="l">En cours</div></div>
			<div class="tdm-card"><div class="n"><?php echo (int) tdm_count_demandes(); ?></div><div class="l">Demandes au total</div></div>
			<div class="tdm-card"><div class="n"><?php echo $nb_vehic; ?></div><div class="l">Véhicules en ligne</div></div>
		</div>

		<ul class="subsubsub">
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tdm-dashboard' ) ); ?>" <?php echo $filtre ? '' : 'class="current"'; ?>>Toutes</a> |</li>
			<?php $i = 0; foreach ( $statuts as $k => $label ) : $i++; ?>
				<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tdm-dashboard&statut=' . $k ) ); ?>" <?php echo $filtre === $k ? 'class="current"' : ''; ?>><?php echo esc_html( $label ); ?></a><?php echo $i < count( $statuts ) ? ' |' : ''; ?></li>
			<?php endforeach; ?>
		</ul>
		<br class="clear">

		<?php if ( ! $demandes ) : ?>
			<div class="tdm-empty">Aucune demande pour l'instant. Elles arriveront ici dès que quelqu'un remplit le formulaire du site.</div>
		<?php else : ?>
			<table class="tdm-table">
				<thead><tr><th>Date</th><th>Client</th><th>Projet</th><th>Message</th><th>Statut</th><th>Actions</th></tr></thead>
				<tbody>
				<?php foreach ( $demandes as $d ) :
					$m      = function ( $k ) use ( $d ) { return get_post_meta( $d->ID, '_tdm_' . $k, true ); };
					$statut = $m( 'statut' ) ?: 'nouveau';
					?>
					<tr>
						<td><?php echo esc_html( get_the_date( 'd/m/Y H:i', $d ) ); ?></td>
						<td>
							<strong><?php echo esc_html( $m( 'nom' ) ); ?></strong><br>
							<a href="mailto:<?php echo esc_attr( $m( 'email' ) ); ?>"><?php echo esc_html( $m( 'email' ) ); ?></a><br>
							<?php if ( $m( 'tel' ) ) : ?><a href="tel:<?php echo esc_attr( $m( 'tel' ) ); ?>"><?php echo esc_html( $m( 'tel' ) ); ?></a><?php endif; ?>
						</td>
						<td>
							<?php echo esc_html( $m( 'modele' ) ?: '-' ); ?><br>
							<small>Budget : <?php echo esc_html( $m( 'budget' ) ?: '-' ); ?></small>
						</td>
						<td>
							<?php if ( $m( 'message' ) ) : ?>
								<details><summary>Lire</summary><p><?php echo esc_html( $m( 'message' ) ); ?></p></details>
							<?php else : ?>-<?php endif; ?>
						</td>
						<td><span class="tdm-badge <?php echo esc_attr( $statut ); ?>"><?php echo esc_html( $statuts[ $statut ] ?? $statut ); ?></span></td>
						<td class="tdm-actions">
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<?php wp_nonce_field( 'tdm_demande_' . $d->ID ); ?>
								<input type="hidden" name="action" value="tdm_demande_action">
								<input type="hidden" name="demande_id" value="<?php echo (int) $d->ID; ?>">
								<input type="hidden" name="do" value="statut">
								<select name="statut">
									<?php foreach ( $statuts as $k => $label ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $statut, $k ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
								<button class="button">OK</button>
							</form>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Supprimer cette demande ?');">
								<?php wp_nonce_field( 'tdm_demande_' . $d->ID ); ?>
								<input type="hidden" name="action" value="tdm_demande_action">
								<input type="hidden" name="demande_id" value="<?php echo (int) $d->ID; ?>">
								<input type="hidden" name="do" value="delete">
								<button class="button button-link-delete">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
