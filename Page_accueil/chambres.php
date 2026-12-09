<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chambres d'hôtes – Au Bon Accueil, ferme auberge</title>
  <meta name="description" content="Découvrez les 4 chambres d'hôtes de la ferme auberge Au Bon Accueil, dans les Alpes : Edelweiss, Chamois, Mélèze et Génépi.">
  <!-- À REMPLACER : lien vers la feuille de style commune de l'US4 -->
  <!-- <link rel="stylesheet" href="css/style.css"> -->
  <!-- Style provisoire : à supprimer quand le CSS commun est en place -->
  <style>
    :root { --texte: #2b2b2b; --fond: #ffffff; --accent: #3d5a45; --fond-photo: #dfe3dc; }
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; line-height: 1.6; margin: 0; color: var(--texte); background: var(--fond); }
    main { max-width: 1100px; margin: 0 auto; padding: 1rem; }
    h1, h2 { line-height: 1.25; }
    h1 { margin-bottom: .25rem; }
    .intro { max-width: 65ch; }
    .chambres { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
    .chambre { border: 1px solid #d5d9d2; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column; }
    .chambre figure { margin: 0; }
    .chambre img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; background: var(--fond-photo); }
    .chambre .contenu { padding: 1rem; }
    .chambre h2 { margin: 0 0 .25rem; color: var(--accent); }
    .couchage { margin: 0 0 .75rem; font-weight: bold; font-size: .95rem; }
    .chambre p { margin: 0; }
    .commun { border-top: 1px solid #d5d9d2; padding-top: 1rem; max-width: 65ch; }
    .commun h2 { font-size: 1.15rem; }
  </style>
</head>
<body>

  <!-- À REMPLACER : en-tête et navigation partagés (US4) -->

  <main>
    <h1>Nos chambres d'hôtes</h1>
    <p class="intro">
      Quatre chambres, quatre noms et autant d'ambiances, au cœur de la ferme.
      Chacune ouvre sur les sommets ou sur le verger.
    </p>

    <section class="chambres" aria-label="Les 4 chambres">

      <article class="chambre" id="edelweiss">
        <figure>
          <img src="images/chambre-edelweiss.jpg" alt="Chambre Edelweiss : lit double sous les poutres apparentes, balcon face aux sommets" width="800" height="600" loading="lazy">
        </figure>
        <div class="contenu">
          <h2>Edelweiss</h2>
          <p class="couchage">2 personnes · lit double 160 cm</p>
          <p>
            Notre chambre la plus romantique, sous les poutres apparentes de la vieille ferme.
            Son balcon plein sud donne sur les sommets, et la salle de bain dispose d'une douche
            à l'italienne. Le matin, le soleil entre directement dans la chambre.
          </p>
        </div>
      </article>

      <article class="chambre" id="chamois">
        <figure>
          <img src="images/chambre-chamois.jpg" alt="Chambre Chamois : deux lits simples, bureau et vue sur les alpages" width="800" height="600" loading="lazy">
        </figure>
        <div class="contenu">
          <h2>Chamois</h2>
          <p class="couchage">2 personnes · deux lits simples de 90 cm, jumelables</p>
          <p>
            Pensée pour les randonneurs : vue sur les alpages, bureau et placard avec séchoir
            à chaussures. On rejoint les sentiers directement depuis la porte de la ferme,
            et on rentre se réchauffer après la marche.
          </p>
        </div>
      </article>

      <article class="chambre" id="meleze">
        <figure>
          <img src="images/chambre-meleze.jpg" alt="Chambre Mélèze : grande chambre familiale entièrement habillée de bois" width="800" height="600" loading="lazy">
        </figure>
        <div class="contenu">
          <h2>Mélèze</h2>
          <p class="couchage">4 personnes · un lit double et deux lits simples</p>
          <p>
            La chambre familiale, entièrement habillée de bois de mélèze. Assez grande pour les
            enfants, avec un coin jeux et une salle de bain avec baignoire. Les familles y
            retrouvent le calme après une journée à la ferme.
          </p>
        </div>
      </article>

      <article class="chambre" id="genepi">
        <figure>
          <img src="images/chambre-genepi.jpg" alt="Chambre Génépi : lit double, canapé-lit et coin salon donnant sur le verger" width="800" height="600" loading="lazy">
        </figure>
        <div class="contenu">
          <h2>Génépi</h2>
          <p class="couchage">2 à 3 personnes · lit double et canapé-lit</p>
          <p>
            Une chambre lumineuse avec un petit coin salon qui donne sur le verger. Elle convient
            aux couples comme aux voyageurs avec un enfant, et elle est idéale pour un séjour
            un peu plus long.
          </p>
        </div>
      </article>

    </section>

    <section class="commun" aria-labelledby="commun-titre">
      <h2 id="commun-titre">Dans toutes nos chambres</h2>
      <p>
        Linge de maison fourni, salle de bain privative et petit-déjeuner avec les produits
        de la ferme.
      </p>
    </section>

    <!-- US14 (sprint 2) : vidéo de la plus belle chambre, à placer ici -->
    <!-- US15 (sprint 2) : types de location (nuit, demi-pension, pension complète), à placer ici -->
    <!-- US16 (sprint 2) : lien vers la réservation en ligne, à ajouter quand la page existe -->
  </main>

  <!-- À REMPLACER : pied de page partagé (US4), avec le lien « Mentions légales » -->

</body>
</html>
