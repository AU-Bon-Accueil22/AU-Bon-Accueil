<?php
require_once __DIR__ . '/bdd.php';

$position = [45.3798, 6.5048];
[$latitude, $longitude] = $position;
$lienCarte = "https://www.openstreetmap.org/?mlat=$latitude&mlon=$longitude#map=15/$latitude/$longitude";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Localisation — <?= htmlspecialchars($ferme['nom']) ?></title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        #carte-localisation {
            height: 400px;
            margin: 1rem 0 0.75rem;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            z-index: 0;
        }

        .repere-rouge span {
            display: block;
            position: relative;
            width: 26px;
            height: 26px;
            margin-top: 3px;
            background: #d22530;
            border: 2px solid #fff;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            box-shadow: 0 1px 5px #0006;
        }

        .repere-rouge span::after {
            content: "";
            position: absolute;
            inset: 7px;
            background: #fff;
            border-radius: 50%;
        }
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
                    <li><a href="contact.php" class="active" aria-current="page">Accès &amp; Horaires</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="section container">
        <h1>Localisation</h1>
        <div id="carte-localisation" role="region" aria-label="Carte de localisation de la ferme-auberge" hidden></div>
        <p><a href="<?= htmlspecialchars($lienCarte) ?>">Ouvrir la carte dans OpenStreetMap</a></p>
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($ferme['nom']) ?> — Tous droits réservés.</p>
            <a href="mentions-legales.php">Mentions légales</a>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        function afficherCarte(position) {
            const blocCarte = document.getElementById('carte-localisation');
            blocCarte.hidden = false;

            const carte = L.map(blocCarte, { scrollWheelZoom: false }).setView(position, 15);
            carte.attributionControl.setPrefix(false);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© <a href="https://www.openstreetmap.org/copyright">Contributeurs OpenStreetMap</a>'
            }).addTo(carte);

            const iconeRouge = L.divIcon({
                className: 'repere-rouge',
                html: '<span aria-hidden="true"></span>',
                iconSize: [26, 34],
                iconAnchor: [13, 34]
            });
            L.marker(position, {
                icon: iconeRouge,
                title: 'Centre de Saint-Martin-de-Belleville'
            }).addTo(carte).bindPopup('Saint-Martin-de-Belleville');
        }

        if (window.L) {
            afficherCarte(<?= json_encode($position) ?>);
        }
    </script>
</body>
</html>
