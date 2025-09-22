<?php

/***************************************************
** Fichier : ressources_communes.php              **
****************************************************
** Date de début développement : 29/11/2023       **
****************************************************
** Historique :                                   **
****************************************************/

// Fonction qui utilise en paramètre le code du patient et la connexion à la BDD et qui retourne toutes les données qui concernent le patient
function getPatientByCode($Code, $connexion) {
    $sql = "SELECT pa.Code, Code_Pays, Code_Motif, Sexe, Nom, Prénom, Date_Naiss, Numéro_SécSoc, Date_1_entrée, 
            p.Libellé LB_PAYS, m.Libellé LB_MOTIF, s.Libellé LB_SEXE
            FROM Patients pa
            JOIN Pays p ON p.Code=pa.Code_Pays
            JOIN Motifs m ON m.Code=pa.Code_Motif
            JOIN Sexe s ON s.Code=pa.Sexe
            WHERE pa.Code=$Code";

    $resultat = mysqli_query($connexion, $sql);

    if ($resultat) {
        return mysqli_fetch_assoc($resultat);
    } else {
        return null;
    }
}

// Fonction qui utilise en paramètre la connexion à la BDD et récupère le nombre total de patients
function getTotalPatients($connexion) {
    $sql = "SELECT COUNT(*) total
            FROM patients";
    $resultat = mysqli_query($connexion, $sql);
    
    if ($resultat) {
        $row = mysqli_fetch_assoc($resultat);
        return $row['total'];
    } else {
        return 0;
    }
}


?>