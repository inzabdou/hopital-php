<?php

/***************************************************
** Fichier : recherche_patient.php                **
****************************************************
** Date de début développement : 22/11/2023       **
****************************************************
** Historique :                                   **
** 29/11/2023 -> Commentaires                     **
**            -> Modif filtres dates              **
**            -> Tri par ordre alphab résultats   **
**            -> Modif requête SQL                **
****************************************************/

// Connexion à la BDD
include('connexion.php');

// Récupération des valeurs du formulaire
$nom = $_POST['nom'];   
$motif = $_POST['motif'];
$pays = $_POST['pays'];
$annee_debut = $_POST['annee_debut'];
$annee_fin = $_POST['annee_fin'];

// Requête SQL avec les critères de recherche
$sql = "SELECT pa.Code, pa.Nom, pa.Prénom, pa.Date_Naiss, p.Libellé, m.Libellé
        FROM Patients pa
        JOIN Pays p ON p.Code=pa.Code_Pays
        JOIN Motifs m ON m.Code=pa.Code_Motif
        WHERE 1";

// Si certains champs sont remplis
if ($nom !== null) {
    $sql .= " AND pa.Nom LIKE '%$nom%'";
}
if ($motif !== 'Indifférent') {
    $sql .= " AND m.Libellé = '$motif'";
}
if ($pays !== 'Indifférent') {
    $sql .= " AND p.Libellé = '$pays'";
}
if ($annee_debut !== 'Indifférent' && $annee_fin !== 'Indifférent') {
    $sql .= " AND CAST(SUBSTRING(pa.Date_Naiss, 7, 10) AS UNSIGNED) BETWEEN $annee_debut AND $annee_fin";
} elseif ($annee_debut !== 'Indifférent' && $annee_fin == 'Indifférent') {
        $sql .= " AND CAST(SUBSTRING(pa.Date_Naiss, 7, 10) AS UNSIGNED) >= $annee_debut";
} elseif ($annee_debut == 'Indifférent' && $annee_fin !== 'Indifférent') {
        $sql .= " AND CAST(SUBSTRING(pa.Date_Naiss, 7, 10) AS UNSIGNED) <= $annee_fin";
} 

// Ajout du tri par ordre alphabétique à la fin des critères de sélection
$sql .= " ORDER BY pa.Nom, pa.Prénom";

// Exécution de la requête
$resultat = mysqli_query($connexion, $sql);

// Capture des résultats
ob_start();

if (isset($_POST['rechercher']) && $resultat) {
    // Vérification si des résultats ont été trouvés
    if (mysqli_num_rows($resultat) > 0) {
        while ($row = mysqli_fetch_assoc($resultat)) {
            echo '<div class="result-item"><a href="php/fiche_patient.php?id='. $row['Code'].'">' . $row['Nom'] . " " . $row['Prénom'] . '</a></div>';
        }
    } else {
        echo '<p> Aucun résultat trouvé </p>';
    }
    mysqli_free_result($resultat);
}

// Fermer la connexion à la base de données
mysqli_close($connexion);

?>
