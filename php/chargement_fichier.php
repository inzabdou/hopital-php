<?php

/***************************************************
** Fichier : chargement_fichier.php                    **
****************************************************
** Date de début développement : 19/12/2023       **
****************************************************
** Historique :                                   **
****************************************************/

include('connexion.php');

$patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
$type_fichier = isset($_POST['type_fichier']) ? $_POST['type_fichier'] : null;

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_FILES["chargement_fichier"]) && $_FILES["chargement_fichier"]["error"] == 0) {
        
        // Répertoire de destination pour les fichiers téléchargés
        $upload_dir = "../img/{$patient_id}/";

        // Assurez-vous que le répertoire existe, sinon, créez-le
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Nom du fichier
        $media_name = basename($_FILES["chargement_fichier"]["name"]);

        if ($type_fichier == 'Prescription') {
            $file_info = pathinfo($media_name);
            $file_extension = strtolower($file_info['extension']);

            if ($file_extension != 'pdf') {
                echo "Veuillez sélectionner un fichier PDF.";
                exit; // Arrête le script si le fichier n'est pas un PDF
            }
        }
        
        // Chemin complet du fichier
        $target_path = $upload_dir . $media_name;

        // Vérifier la taille du fichier
        $max_file_size = 1 * 1024 * 1024; // 1 Mo en octets
        if (filesize($target_path) > $max_file_size) {
            $error_message = "La taille du fichier dépasse la limite autorisée de 1 Mo.";
            // Arrête le script si la taille du fichier est trop grande
            exit($error_message);
        }

        // Déplacer le fichier téléchargé vers le répertoire de destination
        if (move_uploaded_file($_FILES["chargement_fichier"]["tmp_name"], $target_path)) {

            // Récupération du nombre de fichiers existants pour le patient
            $sql_count_files = "SELECT COUNT(*) AS total_files FROM fichiers WHERE ID_PATIENT = '$patient_id'";
            $result_count_files = mysqli_query($connexion, $sql_count_files);
            $row_count_files = mysqli_fetch_assoc($result_count_files);
            $total_files = $row_count_files['total_files'];

            // Nouvel ID_FICHIER
            $new_file_id = $total_files + 1;

            $dateCreationFichier = date("d/m/Y h:i:s", filectime($target_path));

            // Insertion dans la base de données
            $sql_insert_media = "INSERT INTO fichiers (ID_FICHIER, ID_PATIENT, LB_NOM, DT_CHARGEMENT, DT_CREATION, LB_TYPE) 
                                 VALUES ('$new_file_id', '$patient_id', '$media_name', DATE_FORMAT(NOW(), '%d/%m/%Y %H:%i:%s'), '$dateCreationFichier', '$type_fichier')";
            mysqli_query($connexion, $sql_insert_media);

            echo "Le fichier a été téléchargé avec succès. Nouvel ID_FICHIER : $new_file_id";

        } else {
            echo "Une erreur s'est produite lors du téléchargement du fichier.";
        }
    } else {
        echo "Veuillez sélectionner un fichier.";
    }
}

// Fermer la connexion
mysqli_close($connexion);

// Redirection vers la fiche patient
header("Location: fiche_patient.php?id=$patient_id");
exit;
?>
