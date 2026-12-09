<?php
require_once __DIR__ . '/bdd.php';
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
            <a href="Presentation.php" class="logo"><?= htmlspecialchars($ferme['nom']) ?></a>
            <nav aria-label="Navigation principale">
                <ul class="nav-links">
                    <li><a href="Presentation.php" class="active">Accueil</a></li>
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