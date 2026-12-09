<?php
require_once __DIR__ . '/bdd.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mentions légales – Au Bon Accueil, ferme auberge</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <style>
    body { font-family: Arial, Helvetica, sans-serif; line-height: 1.6; margin: 0; }
    main { max-width: 800px; margin: 0 auto; padding: 1rem; }
    h1, h2 { line-height: 1.25; }
    h2 { margin-top: 2rem; }
    dt { font-weight: bold; margin-top: .75rem; }
    dd { margin: 0 0 0 1rem; }
  </style>
</head>
<body>

  <header class="navbar">
        <div class="container nav-content">
            <a href="Presentation.php" class="logo"><?= htmlspecialchars($ferme['nom']) ?></a>
            <nav aria-label="Navigation principale">
                <ul class="nav-links">
                    <li><a href="Presentation.php">Accueil</a></li>
                    <li><a href="restaurant.php">Restaurant</a></li>
                    <li><a href="boutique.php">Boutique</a></li>
                    <li><a href="chambres.php">Chambres d'hôtes</a></li>
                    <li><a href="contact.php">Accès & Horaires</a></li>
                </ul>
            </nav>
        </div>
    </header>

  <main>
    <h1>Mentions légales</h1>
    <p>Dernière mise à jour : 09/12/2026</p>

    <section id="editeur">
      <h2>Éditeur du site</h2>
      <dl>
        <dt>Nom de l'établissement</dt>
        <dd>Au Bon Accueil, ferme auberge</dd>
        <dt>Forme juridique</dt>
        <dd>Exploitation agricole à responsabilité limitée (EARL) au capital de 20 000 €</dd>
        <dt>Adresse</dt>
        <dd>Lieu-dit Les Mélèzes, 12 chemin des Alpages, 73440 Saint-Martin-de-Belleville, France</dd>
        <dt>Téléphone</dt>
        <dd>04 65 71 00 01</dd>
        <dt>E-mail</dt>
        <dd>contact@aubonaccueil-ferme.example</dd>
        <dt>Numéro SIRET</dt>
        <dd>123 456 789 00012</dd>
        <dt>Directeur de la publication</dt>
        <dd>Jean Dupont</dd>
      </dl>
    </section>

    <section id="hebergeur">
      <h2>Hébergement</h2>
      <dl>
        <dt>Hébergeur</dt>
        <dd>HébergAlpes SAS</dd>
        <dt>Adresse</dt>
        <dd>5 rue des Serveurs, 38000 Grenoble, France</dd>
        <dt>Téléphone</dt>
        <dd>04 65 71 00 02</dd>
      </dl>
    </section>

    <section id="realisation">
      <h2>Conception et réalisation</h2>
      <p>
        Ce site a été réalisé dans le cadre d'un travail pratique de méthode Scrum
        (BUT Informatique, IUT de Laval) par Camille Martin, Lucas Bernard, Emma Roux, Hugo Petit et Léa Moreau.
        Il s'agit d'un projet pédagogique : l'établissement présenté est fictif.
      </p>
    </section>

    <section id="propriete-intellectuelle">
      <h2>Propriété intellectuelle</h2>
      <p>
        L'ensemble des contenus du site (textes, images, vidéos, logo, charte graphique)
        est protégé par le droit de la propriété intellectuelle. Toute reproduction,
        représentation ou diffusion, totale ou partielle, sans autorisation écrite
        préalable de l'éditeur est interdite.
      </p>
      <p>
        Crédits des images et vidéos : images et vidéos libres de droits, source et licence indiquées sous chaque média.
      </p>
    </section>

    <section id="donnees-personnelles">
      <h2>Données personnelles</h2>
      <p>
        Le site collecte des données personnelles uniquement lorsque vous remplissez
        l'un de ses formulaires. Le responsable du traitement est
        Au Bon Accueil, ferme auberge, joignable à l'adresse e-mail indiquée ci-dessus.
      </p>
      <dl>
        <dt>Réservation en ligne (restaurant et chambres)</dt>
        <dd>
          Finalité : traiter votre demande de réservation. Données collectées :
          nom, prénom, e-mail, téléphone, dates du séjour ou du repas, nombre de personnes.
          Durée de conservation : 3 ans après la dernière réservation.
        </dd>
        <dt>Avis des clients</dt>
        <dd>
          Finalité : publier et gérer les avis déposés sur le site. Données collectées :
          nom ou pseudo, texte de l'avis, note. Durée de conservation : 3 ans après la publication de l'avis.
        </dd>
        <dt>Newsletter</dt>
        <dd>
          Finalité : vous envoyer les actualités de la ferme auberge, avec votre
          consentement. Donnée collectée : adresse e-mail. Durée de conservation :
          jusqu'à votre désinscription, puis suppression sous 30 jours. Chaque message contient un
          lien de désinscription.
        </dd>
      </dl>
      <p>
        Vos données ne sont pas vendues. Elles ne sont communiquées à aucun tiers.
      </p>
      <p>
        Conformément au règlement général sur la protection des données (RGPD) et à la
        loi « Informatique et Libertés », vous disposez d'un droit d'accès, de
        rectification, d'effacement, de limitation et d'opposition, ainsi que d'un droit
        à la portabilité de vos données. Pour les exercer, écrivez à
        contact@aubonaccueil-ferme.example. Si vous estimez, après nous avoir contactés, que vos
        droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL
        (<a href="https://www.cnil.fr" rel="noopener">www.cnil.fr</a>).
      </p>
    </section>

    <section id="cookies">
      <h2>Cookies</h2>
      <p>
        Ce site utilise uniquement des cookies
        strictement nécessaires à son fonctionnement et ne réalise pas de suivi publicitaire.
        Les contenus intégrés provenant de services tiers (vidéos YouTube, plan de
        localisation) peuvent déposer leurs propres cookies lorsque vous les consultez ;
        reportez-vous aux politiques de confidentialité de ces services.
      </p>
    </section>

    <section id="liens-externes">
      <h2>Liens externes et responsabilité</h2>
      <p>
        Le site contient des liens vers des sites tiers (par exemple YouTube,
        TripAdvisor, réseaux sociaux). L'éditeur n'exerce aucun contrôle sur leur contenu
        et décline toute responsabilité à leur égard. Les informations du site
        (horaires, tarifs, disponibilités) sont données à titre indicatif et peuvent
        être modifiées sans préavis.
      </p>
    </section>

    <section id="droit-applicable">
      <h2>Droit applicable</h2>
      <p>
        Le présent site est soumis au droit français. En cas de litige, les tribunaux
        français sont seuls compétents.
      </p>
    </section>
  </main>

 <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($ferme['nom']) ?> — Tous droits réservés.</p>
            <a href="mentions-legales.php">Mentions légales</a>
        </div>
    </footer>

</body>
</html>
