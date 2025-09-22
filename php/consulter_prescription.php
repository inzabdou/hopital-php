<title> Dernière préscription patient </title>
<?php
include('connexion.php');

// Récupérez l'ID du patient depuis l'URL
$patient_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Effectuez une requête SQL pour obtenir le nom du dernier fichier PDF
$sql_last_pdf = "SELECT LB_NOM FROM fichiers WHERE ID_PATIENT = $patient_id AND LB_TYPE = 'Prescription' ORDER BY DT_CHARGEMENT DESC LIMIT 1";
$result_last_pdf = mysqli_query($connexion, $sql_last_pdf);

if ($result_last_pdf && mysqli_num_rows($result_last_pdf) > 0) {
    $row_last_pdf = mysqli_fetch_assoc($result_last_pdf);
    $pdf_name = $row_last_pdf['LB_NOM'];

    // Affichez le PDF ici (par exemple, avec l'élément <embed>)
    echo "<embed src='../img/{$patient_id}/{$pdf_name}' type='application/pdf' width='100%' height='100%'>";
} else {
    echo "Aucune prescription trouvée pour ce patient.";
}

// Fermez la connexion
mysqli_close($connexion);
?>
