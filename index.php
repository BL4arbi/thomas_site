<?php
/**
 * Page unique du site (one page)
 */
$video   = tdm_hero_video_src();
$envoi   = isset( $_GET['envoi'] ) ? sanitize_key( $_GET['envoi'] ) : '';
$vehicules = get_posts( array(
	'post_type'      => 'td_vehicule',
	'posts_per_page' => 6,
) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ===== EN-TÊTE ===== -->
<header class="site-header">
	<div class="brand">
		<a href="#accueil" class="logo">
			<?php
			if ( has_custom_logo() ) {
				echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'alt' => get_bloginfo( 'name' ) ) );
			} else {
				echo esc_html( strtoupper( get_bloginfo( 'name' ) ?: 'TD MOTORS' ) );
			}
			?>
		</a>
		<button class="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
	</div>
	<nav class="main-nav" aria-label="Navigation principale">
		<a href="#comment">Comment ça marche</a>
		<a href="#vehicules">Véhicules importés</a>
		<a href="#demande" class="nav-cta">Faire une demande</a>
	</nav>
</header>

<main>

	<!-- ===== HERO VIDÉO ===== -->
	<section id="accueil" class="hero">
		<?php if ( $video ) : ?>
			<video class="hero-video" autoplay muted loop playsinline preload="metadata">
				<source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
			</video>
		<?php endif; ?>
		<div class="hero-overlay"></div>
		<div class="hero-content">
			<span class="tag">Spécialiste de l'importation</span>
			<h1><?php echo esc_html( tdm_opt( 'tdm_hero_titre', 'Votre véhicule importé, sans prise de tête.' ) ); ?></h1>
			<p><?php echo esc_html( tdm_opt( 'tdm_hero_soustitre', "Recherche, achat, transport et homologation : on s'occupe de tout." ) ); ?></p>
			<a href="#demande" class="btn btn-blue"><?php echo esc_html( tdm_opt( 'tdm_hero_cta', 'Faire une demande' ) ); ?></a>
		</div>
	</section>

	<div class="blue-band"></div>

	<!-- ===== COMMENT ÇA MARCHE ===== -->
	<section id="comment" class="section">
		<div class="container">
			<h2 class="section-title">Comment ça marche</h2>
			<div class="steps">
				<div class="step"><span class="num">01</span><h3>Votre demande</h3><p>Vous nous dites quel modèle vous cherchez et votre budget.</p></div>
				<div class="step"><span class="num">02</span><h3>Recherche</h3><p>On trouve le véhicule à l'étranger et on le vérifie pour vous.</p></div>
				<div class="step"><span class="num">03</span><h3>Import</h3><p>Achat, transport et démarches douanières pris en charge.</p></div>
				<div class="step"><span class="num">04</span><h3>Livraison</h3><p>Homologation, carte grise, et vous récupérez les clés.</p></div>
			</div>
		</div>
	</section>

	<!-- ===== VÉHICULES IMPORTÉS ===== -->
	<section id="vehicules" class="section section-dark">
		<div class="container">
			<h2 class="section-title">Véhicules importés</h2>
			<div class="cars">
				<?php if ( $vehicules ) : foreach ( $vehicules as $v ) :
					$annee = get_post_meta( $v->ID, '_tdm_annee', true );
					$km    = get_post_meta( $v->ID, '_tdm_km', true );
					$prix  = get_post_meta( $v->ID, '_tdm_prix', true );
					$pays  = get_post_meta( $v->ID, '_tdm_pays', true );
					?>
					<article class="car">
						<div class="car-img">
							<?php if ( has_post_thumbnail( $v ) ) {
								echo get_the_post_thumbnail( $v, 'tdm-vehicule', array( 'loading' => 'lazy' ) );
							} else {
								echo '<div class="car-ph">Photo à venir</div>';
							} ?>
							<?php if ( $pays ) : ?><span class="car-flag"><?php echo esc_html( $pays ); ?></span><?php endif; ?>
						</div>
						<div class="car-body">
							<h3><?php echo esc_html( get_the_title( $v ) ); ?></h3>
							<p class="car-meta"><?php echo esc_html( implode( ' · ', array_filter( array( $annee, $km ? $km . ' km' : '' ) ) ) ); ?></p>
							<?php if ( $v->post_excerpt ) : ?><p><?php echo esc_html( $v->post_excerpt ); ?></p><?php endif; ?>
							<?php if ( $prix ) : ?><p class="car-price"><?php echo esc_html( $prix ); ?> €</p><?php endif; ?>
						</div>
					</article>
				<?php endforeach; else : ?>
					<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
						<article class="car">
							<div class="car-img"><div class="car-ph">Exemple <?php echo (int) $i; ?></div></div>
							<div class="car-body">
								<h3>Véhicule exemple</h3>
								<p class="car-meta">2022 · 35 000 km</p>
								<p>Ajoute tes vrais véhicules dans l'admin : TD Motors &gt; Véhicules.</p>
							</div>
						</article>
					<?php endfor; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<div class="blue-band"></div>

	<!-- ===== FORMULAIRE ===== -->
	<section id="demande" class="section">
		<div class="container narrow">
			<h2 class="section-title">Faire une demande</h2>

			<?php if ( 'ok' === $envoi ) : ?>
				<div class="alert ok">Merci, votre demande est bien envoyée. On revient vers vous rapidement.</div>
			<?php elseif ( 'invalide' === $envoi ) : ?>
				<div class="alert ko">Merci d'indiquer au moins votre nom et un email valide.</div>
			<?php elseif ( 'erreur' === $envoi ) : ?>
				<div class="alert ko">Une erreur est survenue, réessayez.</div>
			<?php endif; ?>

			<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="tdm_contact">
				<?php wp_nonce_field( 'tdm_contact', 'tdm_nonce' ); ?>
				<div class="hp" aria-hidden="true"><label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></div>

				<div class="row">
					<label>Nom *<input type="text" name="nom" required></label>
					<label>Email *<input type="email" name="email" required></label>
				</div>
				<div class="row">
					<label>Téléphone<input type="tel" name="tel"></label>
					<label>Modèle recherché<input type="text" name="modele" placeholder="ex : Audi RS3 2021"></label>
				</div>
				<label>Budget
					<select name="budget">
						<option value="">Choisir</option>
						<option>Moins de 20 000 €</option>
						<option>20 000 - 40 000 €</option>
						<option>40 000 - 70 000 €</option>
						<option>Plus de 70 000 €</option>
					</select>
				</label>
				<label>Message<textarea name="message" rows="5"></textarea></label>
				<button type="submit" class="btn btn-blue">Envoyer ma demande</button>
			</form>
		</div>
	</section>

</main>

<!-- ===== FOOTER ===== -->
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<h4>Menu</h4>
			<a href="#comment">Comment ça marche</a>
			<a href="#vehicules">Véhicules importés</a>
			<a href="#demande">Faire une demande</a>
		</div>
		<div>
			<h4>À propos de nous</h4>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ?: "TD Motors, spécialiste de l'importation de véhicules." ); ?></p>
		</div>
	</div>
	<div class="footer-bottom">© <?php echo esc_html( gmdate( 'Y' ) ); ?> TD MOTORS</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
