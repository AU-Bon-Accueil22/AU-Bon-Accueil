<?php
// Données de l'US 1 : Présentation de la ferme auberge
$ferme = [
    'nom' => 'La Ferme Auberge des Trois Chênes',
    'accroche' => 'De la terre à l’assiette : découvrez une exploitation agricole vivante, une table authentique et des chambres au cœur de la nature.',
    'histoire_titre' => 'Bienvenue dans notre ferme auberge',
    'histoire_p1' => 'Nichée au cœur du bocage, notre ferme auberge perpétue un savoir-faire agricole traditionnel depuis trois générations. Sur nos terres, nous cultivons nos fruits et légumes de saison et élevons nos animaux en plein air dans le respect du bien-être animal et de l’environnement.',
    'histoire_p2' => 'Plus qu’un simple restaurant ou un lieu d’hébergement, la ferme auberge est un lieu de partage. Nous vous accueillons toute l’année pour savourer une cuisine du terroir élaborée avec les produits de l’exploitation, faire le plein de produits fermiers à la boutique ou séjourner au calme dans l’une de nos quatre chambres d’hôtes.',
    'chiffres_cles' => [
        ['valeur' => '45 ha', 'label' => 'de terres cultivées et prairies'],
        ['valeur' => '100 %', 'label' => 'cuisine maison & produits fermiers'],
        ['valeur' => '4', 'label' => 'chambres d’hôtes de charme']
    ],
    'image_hero' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80',
    'image_presentation' => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?auto=format&fit=crop&w=900&q=80'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ferme['nom']) ?> — Accueil</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <!-- Barre de navigation alignée sur les pages "Must" du backlog -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo"><?= htmlspecialchars($ferme['nom']) ?></a>
            <nav aria-label="Navigation principale">
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="restaurant.php">Restaurant</a></li>
                    <li><a href="boutique.php">Boutique</a></li>
                    <li><a href="chambres.php">Chambres d'hôtes</a></li>
                    <li><a href="contact.php">Accès & Horaires</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Bannière d'accueil (Hero) -->
    <section class="hero" style="background-image: url('<?= htmlspecialchars($ferme['image_hero']) ?>');">
        <div class="hero-overlay">
            <div class="container hero-content">
                <span class="badge-terroir">Exploitation Agricole • Table Fermière • Hébergement</span>
                <h1><?= htmlspecialchars($ferme['nom']) ?></h1>
                <p><?= htmlspecialchars($ferme['accroche']) ?></p>
                <a href="#presentation-ferme" class="btn-primary">Découvrir le domaine</a>
            </div>
        </div>
    </section>

    <main>
        <!-- US 1 : Présentation générale de la ferme auberge -->
        <section id="presentation-ferme" class="section container">
            <div class="presentation-grid">
                <div class="presentation-text">
                    <h2><?= htmlspecialchars($ferme['histoire_titre']) ?></h2>
                    <p><?= htmlspecialchars($ferme['histoire_p1']) ?></p>
                    <p><?= htmlspecialchars($ferme['histoire_p2']) ?></p>

                    <!-- Chiffres clés de l'exploitation -->
                    <div class="chiffres-grid">
                        <?php foreach ($ferme['chiffres_cles'] as$chiffre): ?>
                            <div class="chiffre-item">
                                <strong><?= htmlspecialchars($chiffre['valeur']) ?></strong>
                                <span><?= htmlspecialchars($chiffre['label']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="presentation-image">
                    <img src="<?= htmlspecialchars($ferme['image_presentation']) ?>" alt="Vue sur la ferme auberge et ses prairies">
                </div>
            </div>
        </section>

        <!-- Emplacements prévus pour les prochaines US du Sprint 1 :
             - US 2 : Présentation des propriétaires et des équipes
             - US 3 : Nos Valeurs
        -->
    </main>

    <!-- Pied de page avec lien vers US 25 (Mentions légales) -->
    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($ferme['nom']) ?> — Tous droits réservés.</p>
            <a href="mentions-legales.php">Mentions légales</a>
        </div>
    </footer>

</body>
</html>