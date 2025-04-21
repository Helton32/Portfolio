<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - Barast Halick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            width: 100%;
            max-width: 1000px;
            margin: auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: row;
        }
        .sidebar {
            background-color: #343a40;
            color: white;
            padding: 20px;
            height: auto;
            width: 35%;
        }
        .sidebar h2, .sidebar h3 {
            color: white;
        }
        .sidebar .info-icon {
            margin-right: 10px;
        }
        .content {
            padding: 20px;
            width: 65%;
        }
        .content h2 {
            border-bottom: 2px solid #343a40;
            padding-bottom: 5px;
            margin-top: 0;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .photo {
            width: 150px; /* Augmenter la taille de la photo */
            height: 150px; /* Augmenter la taille de la photo */
            border: 2px solid white;
            border-radius: 50%;
            margin-bottom: 20px; /* Ajuster la marge en bas pour plus d'espace */
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto; /* Centrer la photo horizontalement */
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .sidebar h3 {
            margin-top: 30px; /* Espacer les sections de la sidebar */
        }
        .sidebar p {
            margin-bottom: 15px; /* Espacer les éléments textuels */
        }

        /* Styles d'impression */
        @media print {
            .container {
                box-shadow: none;
                width: 100%;
                max-width: none;
                padding: 0;
                margin: 0;
            }
            .sidebar, .content {
                width: 100%;
                box-shadow: none;
                background: none;
                padding: 10px;
            }
            .photo {
                width: 100px; /* Réduire la taille de la photo pour l'impression */
                height: 100px;
                margin-bottom: 10px;
            }
            .content h2 {
                border-bottom: 1px solid #343a40;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Barre latérale gauche -->
        <div class="sidebar">
            <div class="photo">
                <img src="chemin/vers/votre/photo.jpg" >
            </div>
            <div class="text-center">
                <h2>Barast Halick</h2>
                <p>
                    <i class="fas fa-map-marker-alt info-icon"></i>
                    Rivière Roche, Résidence Caraïbes , Fort de France 97200
                </p>
                <p>
                    <i class="fas fa-phone info-icon"></i>
                    0748662887
                </p>
                <p>
                    <i class="fas fa-envelope info-icon"></i>
                    halickdu31@hotmail.fr
                </p>
            </div>

            <h3>Compétences</h3>
            <ul>
                <li>Installation informatique</li>
                <li>Programmation : C, PHP(Laravel),Javascript,React,React Native</li>
                <li>Gestion de projet</li>
                <li>Communication</li>
            </ul>

            <h3>Langues</h3>
            <ul>
                <li>Francais : Langue courante</li>
                <li>Anglais : Bon niveau</li>
                <li>Espagnol : Moyen</li>
            </ul>

            <h3>Centres d'Intérêt</h3>
            <ul>
                <li>Football</li>
                <li>Musculation</li>
                <li>High-tech</li>
                <li>Programmation</li>
            </ul>

            <h3>Références</h3>
            <p>Disponible sur demande </p>
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <h2>
                <i class="fas fa-user-circle info-icon"></i>
                Profil Professionnel
            </h2>
            <p>
                Passionné par l'informatique, je suis un jeune développeur en pleine formation, prêt à relever de nouveaux défis.
                Doté d'un esprit d'initiative et d'une forte motivation, je cherche à mettre en pratique mes compétences dans le cadre d'un stage enrichissant.
                Mon objectif ? Devenir un développeur incontournable dans le domaine des applications web et mobiles.
            </p>

            <h2>
                <i class="fas fa-briefcase info-icon"></i>
                Expérience Professionnelle
            </h2>
            <div>
                <h5>Dépanneur Informatique (Freelance) <i class="fas fa-tools info-icon"></i></h5>
                <p><i>2020 - 2022</i></p>
                <ul>
                    <li>Installation et maintenance de systèmes informatiques avec un haut niveau de satisfaction client.</li>
                    <li>Résolution rapide et efficace des problèmes techniques.</li>
                    <li>Accompagnement personnalisé pour améliorer les performances des équipements des clients.</li>
                </ul>
            </div>
            <div>
                <h5>Gérant de Pizzeria <i class="fas fa-briefcase info-icon"></i></h5>
                <p><i>L'As de Pizz, 2018 - 2020</i></p>
                <ul>
                    <li>Gestion d'une équipe dynamique et optimisation des opérations quotidiennes.</li>
                    <li>Coordination efficace des stocks et des commandes pour une fluidité maximale.</li>
                    <li>Création d'une relation client forte, avec un taux de fidélisation élevé.</li>
                </ul>
            </div>

            <h2>
                <i class="fas fa-graduation-cap info-icon"></i>
                Formation
            </h2>
            <ul>
                <li>TP Concepteur Développeur d'Applications Web/Mobile (2024-2025)</li>(IMFPA Dillon - Martinique)
                <li>Licence Mathematique (2018-2019)</li>(Université Toulouse Mirail)
                <li>Concours TSEEAC et Technicien Meteo (2017)</li>
                <li>DUT Réseaux et Télécoms (2015 - 2016)</li>(IUT de Blagnac)
                <li>Baccalauréat STI2D option SIN (2014-2015)</li>(Lycée Deodat de Severac - Toulouse)
            </ul>

            <h2>
                <i class="fas fa-project-diagram info-icon"></i>
                Projets Réalisés
            </h2>
            <ul>
                <li>StreetFoodDelivery : Création d'une boutique en ligne performante et moderne.</li>
                <li>Green Connect : Site web et application mobile pour thermostat connecté</li>
                <li>Gestion des rendez-vous : Conception d'un logiciel intuitif pour la gestion des rendez-vous techniques.</li>
                <li>To-Do List Dynamique : Développement d'une application interactive pour une gestion optimisée des tâches.</li>
                <li>Portfolio : Réalisation d'un portfolio en ligne pour présenter mes projets et compétences.</li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
