<?php
// Données dynamiques de la ferme (facilement modifiables ou connectables à une BDD plus tard)
$ferme = [
    'nom' => 'La Ferme Auberge du Val Vert',
    'accroche' => 'Cuisine paysanne authentique, produits de notre élevage et accueil chaleureux au cœur de la campagne.',
    'horaires' => 'Ouvert du vendredi soir au dimanche midi — Sur réservation uniquement',
    'telephone' => '02 43 00 00 00',
    'adresse' => 'Lieu-dit Le Val Vert, 53000 Laval',
    'specialites' => [
        [
            'titre' => 'Produits de la ferme',
            'description' => 'Volailles fermières élevées en plein air, légumes du potager bio et fromages affinés sur place.',
            'image' => 'https://images.unsplash.com/photo-1500595046743-cd271d694d30?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'titre' => 'Table d’hôtes & Terroir',
            'description' => 'Menus uniques élaborés au fil des saisons avec les récoltes du matin et recettes traditionnelles.',
            'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'titre' => 'Séjour au calme',
            'description' => 'Trois chambres d’hôtes rénovées en pierre et bois avec vue directe sur les prairies.',
            'image' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=800&q=80'
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ferme['nom']) ?> - Accueil</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <!-- En-tête et navigation -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo"><?= htmlspecialchars($ferme['nom']) ?></a>
            <nav>
                <ul class="nav-links">
                    <li><a href="#presentation">La Ferme</a></li>
                    <li><a href="#savoir-faire">Nos Produits</a></li>
                    <li><a href="#infos">Infos & Réservation</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Bannière principale (Hero) -->
    <section class="hero">
        <div class="hero-overlay">
            <div class="container hero-content">
                <h1>Bienvenue à <?= htmlspecialchars($ferme['nom']) ?></h1>
                <p><?= htmlspecialchars($ferme['accroche']) ?></p>
                <a href="#infos" class="btn-primary">Réserver une table</a>
            </div>
        </div>
    </section>

    <!-- Présentation de la Ferme Auberge -->
    <main>
        <section id="presentation" class="section container">
            <div class="presentation-grid">
                <div class="presentation-text">
                    <h2>Une histoire de famille et de passion</h2>
                    <p>
                        Installée sur 35 hectares de prairies naturelles, notre ferme auberge vous ouvre ses portes pour partager le goût des choses simples. Ici, plus de 80 % des ingrédients servis dans votre assiette proviennent directement de notre exploitation.
                    </p>
                    <p>
                        De l'élevage respectueux de nos animaux jusqu'à la cuisson au feu de bois, nous valorisons un circuit ultra-court, transparent et gourmand.
                    </p>
                </div>
                <div class="presentation-image">
                    <img src="https://images.unsplash.com/photo-1516467508483-a7212febe31a?auto=format&fit=crop&w=800&q=80" alt="Paysage de la ferme">
                </div>
            </div>
        </section>

        <!-- Cartes de présentation (Savoir-faire) -->
        <section id="savoir-faire" class="section bg-light">
            <div class="container">
                <h2 class="section-title">Ce qui fait notre identité</h2>
                <div class="cards-grid">
                    <?php foreach ($ferme['specialites'] as $item): ?>
                        <article class="card">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['titre']) ?>">
                            <div class="card-body">
                                <h3><?= htmlspecialchars($item['titre']) ?></h3>
                                <p><?= htmlspecialchars($item['description']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Informations pratiques -->
        <section id="infos" class="section container infos-box">
            <h2>Venir nous rendre visite</h2>
            <p class="horaires"><?= htmlspecialchars($ferme['horaires']) ?></p>
            <div class="infos-details">
                <div>
                    <strong>Adresse :</strong><br>
                    <?= htmlspecialchars($ferme['adresse']) ?>
                </div>
                <div>
                    <strong>Réservation par téléphone :</strong><br>
                    <a href="tel:<?= str_replace(' ', '', $ferme['telephone']) ?>"><?= htmlspecialchars($ferme['telephone']) ?></a>
                </div>
            </div>
        </section>
    </main>

    <!-- Pied de page -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($ferme['nom']) ?> — Tous droits réservés.</p>
        </div>
    </footer>

</body>
</html>