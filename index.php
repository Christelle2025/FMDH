<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Simule les URL (à adapter selon ton routeur)
$houseUrl = '?page=houses';
$appartementUrl = '?page=appartements';
$loginUrl = '?page=login';

// Données maisons
$maisons = [
    [
        'titre' => 'Maison très spacieuse et lumineuse 5 pièces',
        'description' => 'Maison avec jardin, piscine et garage dans secteur calme, proche des écoles des commerces.',
        'prix' => 350000,
        'localisation' => 'Lilles, quartier Bellevue',
        'type' => 'Sale',
        'image' => 'img/home1.jpg'
    ],
    [
        'titre' => 'Villa avec piscine',
        'description' => 'Villa de standing avec piscine et grand terrain.',
        'prix' => 620000,
        'localisation' => 'Nice, proche mer',
        'type' => 'Rent',
        'image' => 'img/home2.jpg'
    ],
    [
        'titre' => 'Maison familiale de 5 pièces',
        'description' => 'Maison de standing avec piscine et grand terrain.',
        'prix' => 620000,
        'localisation' => 'Nice, proche mer',
        'type' => 'Sale',
        'image' => 'img/home3.jpg'
    ],
];

// Données appartements
$appartements = [
    [
    'titre' => 'Maison familiale de 5 pièces',
        'description' => 'Maison de standing avec piscine et grand terrain.',
        'prix' => 620000,
        'localisation' => 'Nice, proche mer',
        'image' => 'img/appart1.jpg', 
        'type' => 'Sale'],
    ['titre' => 'Maison familiale de 5 pièces',
        'description' => 'Maison de standing avec piscine et grand terrain.',
        'prix' => 620000,
        'localisation' => 'Nice, proche mer',
        'image' => 'img/appart2.jpg', 'type' => 'Rent'],
    ['titre' => 'Maison familiale de 5 pièces',
        'description' => 'Maison de standing avec piscine et grand terrain.',
        'prix' => 620000,
        'localisation' => 'Nice, proche mer','image' => 'img/appart3.jpg', 'type' => 'Sale'],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Find My Dream Home</title>
    <style>
 body {
    font-family: Arial, sans-serif;
    background-color: rgb(230, 230, 236);
    margin: 0;
    padding: 0;
        }

  nav {
    background-color: rgb(230, 230, 236);
    padding: 10px 0;
}

.nav-inner {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
}

.logo {
    color: #333;
    margin: 0;
    font-size: 24px;
    font-family: Arial, sans-serif;
    font-weight: bold;
}

ul.nav-links {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 20px;
    align-items: center;
}

ul.nav-links li a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
    padding: 8px 14px;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

ul.nav-links li a:hover {
    background-color: #d1d1d1;
}

.btn-login {
    background-color: #2980b9;
    color: white !important;
    padding: 8px 14px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn-login:hover {
    background-color: #1c5980;
} 

        .main-content {
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .section-annonces {
            margin-bottom: 60px;
        }

        .section-inner {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .section-annonces h1 {
            text-align: left;
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
            position: relative;
            padding-bottom: 10px;
        }

        .section-annonces h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: rgb(205, 208, 210);
            border-radius: 2px;
        }

        .annonces-container {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .annonce {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            width: 400px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .image-container {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-container .type {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: #f4f4f8;
            color: #000;
            padding: 5px 12px;
            border-radius: 5px 0 0 0;
            font-size: 14px;
            font-weight: bold;
        }

        .annonce-content {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .annonce-title {
            font-size: 18px;
            margin: 0 0 10px;
            color: #222;
        }

        .localisation {
            color: #888;
            font-size: 14px;
            margin-bottom: 5px;
        }

       .titre-prix {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.annonce-title {
    font-size: 18px;
    margin: 0;
    color: #222;
    flex: 1; /* Permet au titre de prendre l'espace restant */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.prix {
    font-weight: bold;
    font-size: 16px;
    color: #000;
    white-space: nowrap;
}


        .annonce-description {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
            min-height: 60px;
        }

       .btn-contact {
    background-color: #2980b9;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    margin-top: auto;
    align-self: flex-start;
    transition: background-color 0.3s ease;
}


        .btn-contact:hover {
            background-color: #1c5980;
        }

        .nav-inner {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
}

.login {
    background-color: #2980b9;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    margin-top: auto;
    align-self: flex-start;
    transition: background-color 0.3s ease;
}


        footer {
            background-color: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-inner">
        <h1 class="logo">FindMyDreamHome</h1>
        <ul class="nav-links">
            <li><a href="<?= htmlspecialchars($houseUrl); ?>">Maisons</a></li>
            <li><a href="<?= htmlspecialchars($appartementUrl); ?>">Appartements</a></li>
            <li><a href="/login.php" class="btn-login">Login</a></li>
        </ul>
    </div>
</nav>

<main class="main-content">

    <!-- Section Maisons -->
    <section class="section-annonces">
        <div class="section-inner">
            <h1>Nos annonces de maisons</h1>
            <div class="annonces-container">
                <?php foreach ($maisons as $annonce): ?>
                    <div class="annonce">
                        <div class="image-container">
                            <img src="<?= htmlspecialchars($annonce['image']); ?>" alt="Image de l'annonce">
                            <div class="type"><?= $annonce['type'] === 'Rent' ? 'Rent' : 'Sale'; ?></div>
                        </div>
                        <div class="annonce-content">
                            <!-- mettre le titre et le prix dans la même div -->
                            <div class="titre-prix">
    <h2 class="annonce-title"><?= htmlspecialchars($annonce['titre']); ?></h2>
    <div class="prix"><?= number_format($annonce['prix'], 0, ',', ' '); ?> €</div>
</div>
<div class="localisation"><?= htmlspecialchars($annonce['localisation']); ?></div>

                            <p class="annonce-description"><?= htmlspecialchars($annonce['description']); ?></p>
                            <a href="#" class="btn-contact">CONTACT</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section Appartements -->
    <section class="section-annonces">
        <div class="section-inner">
            <h1>Nos annonces d'appartements</h1>
            <div class="annonces-container">
                <?php foreach ($appartements as $annonce): ?>
                   <div class="annonce">
                        <div class="image-container">
                            <img src="<?= htmlspecialchars($annonce['image']); ?>" alt="Image de l'annonce">
                            <div class="type"><?= $annonce['type'] === 'Rent' ? 'Rent' : 'Sale'; ?></div>
                        </div>
                        <div class="annonce-content">
                            <!-- mettre le titre et le prix dans la même div -->
                            <div class="titre-prix">
                            <h2 class="annonce-title"><?= htmlspecialchars($annonce['titre']); ?></h2>
                            <div class="prix"><?= number_format($annonce['prix'], 0, ',', ' '); ?> €</div>
                        </div>
                        <div class="localisation"><?= htmlspecialchars($annonce['localisation']); ?></div>

                            <p class="annonce-description"><?= htmlspecialchars($annonce['description']); ?></p>
                            <a href="#" class="btn-contact">CONTACT</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<footer>
    <p>&copy; <?= date("Y"); ?> Find My Dream Home - Tous droits réservés.</p>
</footer>

</body>
</html>
