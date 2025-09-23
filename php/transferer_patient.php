<?php
// transferer_patient.php
include('connexion.php');          // Connexion BDD
include('ressources_communes.php'); // Fonctions utiles

// Récupération du patient depuis l'ID GET
$patient_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupération infos patient depuis la BDD
$patient = getPatientByCode($patient_id, $connexion); 
if (!$patient) {
    die("Patient introuvable.");
}

// Département sélectionné via GET
$selectedDept = $_GET['departement'] ?? null;

// Fonction pour récupérer la liste des hôpitaux d’un département
function getHospitalsByDept($dept) {
    $base = "https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/osm-france-healthcare/records";
    $limit = 100; 
    $offset = 0;
    $hospitals = [];

    while (true) {
        $ref = rawurlencode("meta_code_dep:$dept");
        $url = $base . "?limit=$limit&offset=$offset&refine=$ref";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($resp, true);
        if (!$data) break;

        if (isset($data['results'])) {
            $page = $data['results'];
        } elseif (isset($data['records'])) {
            $page = $data['records'];
        } else {
            break;
        }

        if (count($page) === 0) break;

        foreach ($page as $item) {
            $fields = $item['fields'] ?? $item;
            $hospitals[] = [
                'name' => $fields['name'] ?? 'N/A',
                'type' => $fields['type'] ?? 'N/A',
                'commune' => $fields['meta_name_com'] ?? 'N/A',
                'depName' => $fields['meta_name_dep'] ?? 'N/A',
            ];
        }

        if (count($page) < $limit || $offset > 10000) break;
        $offset += $limit;
    }
    return $hospitals;
}

$hospitals = ($selectedDept) ? getHospitalsByDept($selectedDept) : [];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Transfert patient</title>
    <link rel="stylesheet" href="../styles/style2.css">
</head>
<body>
    <h2>Transférer le patient</h2>

    <form method="POST" action="export_pdf.php">
        <!-- Infos patient pré-remplies -->
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($patient['Nom']) ?>" readonly><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($patient['Prénom']) ?>" readonly><br>

        <label>Numéro de sécurité sociale :</label>
        <input type="text" name="num_secu" value="<?= ($patient['Numéro_SécSoc']==0 ? '' : htmlspecialchars($patient['Numéro_SécSoc'])) ?>"><br>

        <label>Sexe :</label>
        <input type="text" name="sexe" value="<?= htmlspecialchars($patient['LB_SEXE']) ?>"><br>

        <label>Date de naissance :</label>
        <input type="text" name="date_naissance" value="<?= htmlspecialchars($patient['Date_Naiss']) ?>"><br>

        <label>Pays :</label>
        <input type="text" name="pays" value="<?= htmlspecialchars($patient['LB_PAYS']) ?>"><br>

        <hr>

        <!-- Sélection du département -->
        <label for="departement">Choisir un département :</label>
        <select name="departement" id="departement" onchange="window.location.href='transferer_patient.php?id=<?= $patient_id ?>&departement='+this.value;">
            <option value="">-- Sélectionnez --</option>
            <?php
            $departements = ["01","02","03","04","05","06","07","08","09","10",
                             "11","12","13","14","15","16","17","18","19","21",
                             "22","23","24","25","26","27","28","29","2A","2B",
                             "30","31","32","33","34","35","36","37","38","39",
                             "40","41","42","43","44","45","46","47","48","49",
                             "50","51","52","53","54","55","56","57","58","59",
                             "60","61","62","63","64","65","66","67","68","69",
                             "70","71","72","73","74","75","76","77","78","79",
                             "80","81","82","83","84","85","86","87","88","89",
                             "90","91","92","93","94","95"];
            foreach ($departements as $dept) {
                $selected = ($dept === $selectedDept) ? "selected" : "";
                echo "<option value=\"$dept\" $selected>$dept</option>";
            }
            ?>
        </select>
        <br><br>

        <!-- Sélection hôpital -->
        <?php if ($selectedDept && count($hospitals) > 0): ?>
            <label for="hopital">Choisir un hôpital :</label>
            <select name="hopital" id="hopital" required>
                <?php foreach ($hospitals as $h): ?>
                    <option value="<?= htmlspecialchars($h['name']) ?>">
                        <?= htmlspecialchars($h['name'] . " (" . $h['type'] . ") — " . $h['commune']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
        <?php elseif ($selectedDept): ?>
            <p>Aucun hôpital trouvé pour ce département.</p>
        <?php endif; ?>

        <!-- Bouton exporter PDF -->
        <button type="submit">Exporter le PDF de transfert</button>
    </form>
</body>
</html>
