
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php

/***************************************************
** Fichier : connexion.php                        **
****************************************************
** Date de début développement : 22/11/2023       **
****************************************************/

    $serveur = "localhost";
    $utilisateur = "user1";
    $mot_de_passe = "hcetylop";
    $base_de_donnees = "hopital_php";

    // Connexion à la base de données
    $connexion = mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base_de_donnees, port: 3308);

    // Vérifier la connexion
    if (!$connexion) {
        die("Echec de la connexion à la base de données : " . mysqli_connect_error());
    }
?>
