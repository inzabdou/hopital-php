<?php
include ('connexion.php');
    
$sql = mysqli_query($connexion, 'SELECT ID_PATIENT, ID_FICHIER, DT_CREATION FROM fichiers');
// Récupération des lignes de la tables 'fichiers' et stockage des champs dans des variables
while($row2 = mysqli_fetch_assoc($sql)) {
    $creationDate = $row2['DT_CREATION'];
    $id = $row2['ID_FICHIER'];
    $idpat = $row2['ID_PATIENT'];

    // Check si le fichier existe avec la bonne date de création dans le dossier
    $folderPath = "../img/".$idpat;
    $matchingFiles = glob("$folderPath/*");
    
    // Check des fichiers avec la date de création correspondante
    foreach ($matchingFiles as $file) {
        if (date("d/m/Y h:i:s", filectime($file)) == $creationDate)
            break;
    }
    if (!empty($matchingFiles)) {
        // Mise à jour de la ligne bdd avec le nouveau nom du fichier
        $newFileName = basename($file);
        $sql_update = mysqli_query($connexion,"UPDATE fichiers SET LB_NOM ='".$newFileName."' WHERE ID_FICHIER=$id AND ID_PATIENT = $idpat");
    } else {
        // Si le fichier n'a pas été trouvé, suppression de la ligne dans la bdd
        $sql_delete = mysqli_query($connexion,"DELETE FROM fichiers WHERE ID_FICHIER = $id AND ID_PATIENT = $idpat");
    }

}
#echo 'Script executed successfully.';


?>
