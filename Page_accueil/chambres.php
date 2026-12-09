<?php
require_once __DIR__ . '/bdd.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chambres d'hôtes — <?= htmlspecialchars($ferme['nom']) ?></title>
    <meta name="description" content="Découvrez les 4 chambres d'hôtes de la ferme auberge <?= htmlspecialchars($ferme['nom']) ?> : Edelweiss, Chamois, Mélèze et Génépi.">
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <!-- Barre de navigation commune -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="Presentation.php" class="logo"><?= htmlspecialchars($ferme['nom']) ?></a>
            <nav aria-label="Navigation principale">
                <ul class="nav-links">
                    <li><a href="Presentation.php">Accueil</a></li>
                    <li><a href="restaurant.php">Restaurant</a></li>
                    <li><a href="boutique.php">Boutique</a></li>
                    <li><a href="chambres.php" class="active">Chambres d'hôtes</a></li>
                    <li><a href="contact.php">Accès & Horaires</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- En-tête de la page Chambres (US 13) -->
        <section class="section container">
            <div class="section-header">
                <h1>Nos chambres d'hôtes</h1>
                <p>
                    Quatre chambres, quatre noms et autant d'ambiances, au cœur de la ferme.
                    Chacune ouvre sur les sommets ou sur le verger.
                </p>
            </div>

            <!-- Grille des 4 chambres -->
            <div class="chambres-grid" aria-label="Les 4 chambres">

                <article class="chambre-card" id="edelweiss">
                    <figure class="chambre-media">
                        <img src="https://images.unsplash.com/photo-1595576508898-0ad5c879a061?auto=format&fit=crop&w=800&q=80" alt="Chambre Edelweiss : lit double sous les poutres apparentes" width="800" height="600" loading="lazy">
                    </figure>
                    <div class="chambre-contenu">
                        <h2>Edelweiss</h2>
                        <p class="couchage">2 personnes · lit double 160 cm</p>
                        <p>
                            Notre chambre la plus romantique, sous les poutres apparentes de la vieille ferme.
                            Son balcon plein sud donne sur les sommets, et la salle de bain dispose d'une douche
                            à l'italienne. Le matin, le soleil entre directement dans la chambre.
                        </p>
                    </div>
                </article>

                <article class="chambre-card" id="chamois">
                    <figure class="chambre-media">
                        <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80" alt="Chambre Chamois : deux lits simples et ambiance montagne" width="800" height="600" loading="lazy">
                    </figure>
                    <div class="chambre-contenu">
                        <h2>Chamois</h2>
                        <p class="couchage">2 personnes · deux lits simples de 90 cm, jumelables</p>
                        <p>
                            Pensée pour les randonneurs : vue sur les alpages, bureau et placard avec séchoir
                            à chaussures. On rejoint les sentiers directement depuis la porte de la ferme,
                            et on rentre se réchauffer après la marche.
                        </p>
                    </div>
                </article>

                <article class="chambre-card" id="meleze">
                    <figure class="chambre-media">
                        <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80" alt="Chambre Mélèze : grande chambre familiale habillée de bois" width="800" height="600" loading="lazy">
                    </figure>
                    <div class="chambre-contenu">
                        <h2>Mélèze</h2>
                        <p class="couchage">4 personnes · un lit double et deux lits simples</p>
                        <p>
                            La chambre familiale, entièrement habillée de bois de mélèze. Assez grande pour les
                            enfants, avec un coin jeux et une salle de bain avec baignoire. Les familles y
                            retrouvent le calme après une journée à la ferme.
                        </p>
                    </div>
                </article>

                <article class="chambre-card" id="genepi">
                    <figure class="chambre-media">
                        <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=800&q=80" alt="Chambre Génépi : chambre lumineuse avec coin salon donnant sur le verger" width="800" height="600" loading="lazy">
                    </figure>
                    <div class="chambre-contenu">
                        <h2>Génépi</h2>
                        <p class="couchage">2 à 3 personnes · lit double et canapé-lit</p>
                        <p>
                            Une chambre lumineuse avec un petit coin salon qui donne sur le verger. Elle convient
                            aux couples comme aux voyageurs avec un enfant, et elle est idéale pour un séjour
                            un peu plus long.
                        </p>
                    </div>
                </article>

            </div>

            <!-- Équipements et services inclus -->
            <div class="chambres-commun" aria-labelledby="commun-titre">
                <h2 id="commun-titre">Dans toutes nos chambres</h2>
                <p>
                    Linge de maison fourni, salle de bain privative et petit-déjeuner inclus élaboré avec les produits
                    de la ferme.
                </p>
            </div>

            <!-- US14 (sprint 2) : vidéo de la plus belle chambre, à placer ici -->
            <!-- US15 (sprint 2) : types de location (nuit, demi-pension, pension complète), à placer ici -->
            <!-- US16 (sprint 2) : lien vers la réservation en ligne, à ajouter quand la page existe -->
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