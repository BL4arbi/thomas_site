# TD Motors - thème WordPress one page

Thème WordPress (classique, PHP) pour tdmotors.fr :

- One page : vidéo en fond, Comment ça marche, Véhicules importés, Faire une demande, footer
- Police TikTok Sans en Extra Expanded (axe largeur à 150 %) chargée depuis jsDelivr
- Palette blanc / noir / bleu `#1f23f4`, bleu sur les CTA et en bandes
- Formulaire de contact : chaque demande est enregistrée en base + mail envoyé à l'adresse admin
- Tableau de bord dans wp-admin (menu **TD Motors**) : compteurs, liste des demandes, statut Nouveau / En cours / Traité, suppression
- Véhicules gérés dans l'admin (**TD Motors > Véhicules**) : photo, année, km, prix, pays

Aucun plugin requis.

## Structure

```
style.css               en-tête du thème
functions.php           chargement + assets
index.php               la page unique
inc/post-types.php      véhicules + demandes
inc/contact-form.php    traitement du formulaire
inc/admin-dashboard.php tableau de bord admin
inc/customizer.php      vidéo + textes du hero
assets/css/main.css
assets/js/main.js
```

## Déploiement via GitHub sur WordPress.com

> Les déploiements GitHub demandent un plan WordPress.com Business ou Commerce.

1. Créer un repo GitHub (ex : `tdmotors-theme`) et pousser ce dossier à la racine :
   ```bash
   git remote add origin https://github.com/<ton-compte>/tdmotors-theme.git
   git push -u origin main
   ```
2. Sur WordPress.com : ton site > **Deployments** (ou Hosting > Deployments) > connecter GitHub.
3. Choisir le repo, la branche `main`, et comme destination :
   `/wp-content/themes/tdmotors-onepage`
4. Mode **Simple**, activer le déploiement automatique à chaque push.
5. Lancer un premier déploiement, puis **Apparence > Thèmes** > activer **TD Motors One Page**.

## Réglages après activation

- **Apparence > Personnaliser > TD Motors : section vidéo** : uploader la vidéo MP4 (courte, < 10 Mo idéalement) et changer les textes
- **Apparence > Personnaliser > Identité du site** : logo (sinon le nom du site s'affiche en gros)
- **TD Motors > Véhicules** : ajouter les voitures importées
- **TD Motors** : voir les demandes du formulaire

## Tester en local (optionnel)

```bash
npx @wordpress/env start   # nécessite Docker, avec un .wp-env.json { "themes": ["."] }
```
