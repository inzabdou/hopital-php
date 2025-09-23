<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
require_once('../tcpdf/tcpdf.php');

// Récupération des données du formulaire POST
$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$num_secu = $_POST['num_secu'] ?? '';
$sexe = $_POST['sexe'] ?? '';
$date_naissance = $_POST['date_naissance'] ?? '';
$pays = $_POST['pays'] ?? '';
$departement = $_POST['departement'] ?? '';
$hopital = $_POST['hopital'] ?? '';

if (!$nom || !$prenom || !$departement || !$hopital) {
    die("Données manquantes. Veuillez revenir au formulaire.");
}

// Création du PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Paramètres du document
$pdf->SetCreator('Application Hopital');
$pdf->SetAuthor('Hopital');
$pdf->SetTitle('Demande de transfert patient');
$pdf->SetMargins(20, 20, 20, true);
$pdf->SetAutoPageBreak(TRUE, 20);

// Ajouter une page
$pdf->AddPage();

$date_demande = date('d/m/Y');

// Contenu HTML
$html = <<<EOD
<h1 style="text-align:center;">Demande de transfert de patient</h1>
<p><b>Patient :</b> $nom $prenom</p>
<p><b>Numéro de sécurité sociale :</b> $num_secu</p>
<p><b>Sexe :</b> $sexe</p>
<p><b>Date de naissance :</b> $date_naissance</p>
<p><b>Pays :</b> $pays</p>
<hr>
<h2>Destination</h2>
<p><b>Département :</b> $departement</p>
<p><b>Hôpital :</b> $hopital</p>
<p>Nous demandons le transfert du patient vers l'hôpital ci-dessus pour prise en charge médicale appropriée.</p>
<hr>
<p>Date de la demande : $date_demande</p>
EOD;

// Écriture du HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Génération et affichage du PDF
$pdf->Output("transfert_{$nom}_{$prenom}.pdf", 'I');
