<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="fr">

<!--************************************************
** Fichier : index.php                            **
****************************************************
** Date de début développement : 22/11/2023       **
****************************************************
** Historique :                                   **
** 29/11/2023 -> Commentaires                     **
**            -> Modif selecteurs                 **
** 13/12/2023 -> Inclusion script maj nom         **
****************************************************-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôpital : Base de données</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    
<?php
session_start();


// Vérifie si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rechercher'])) {
    // Stocke les valeurs du form dans la session   
    $_SESSION['nom'] = $_POST['nom'];
    $_SESSION['motif'] = $_POST['motif'];
    $_SESSION['pays'] = $_POST['pays'];
    $_SESSION['annee_debut'] = $_POST['annee_debut'];
    $_SESSION['annee_fin'] = $_POST['annee_fin'];
}



?>

<div class="container">
    <form method="post" action="index.php">
    <div class="header">
        <img class="icon" src="img/hospital-buildings.png" width="50" margin-left="100"/>
        <!-- saut de ligne en HTML -->
        <div class="title" style="white-space:pre-wrap;">
       Hôpital :
     Base de données
        </div>
    </div>
        <label for="nom">Nom du patient</label>
        <input type="text" id="nom" name="nom" placeholder="Tapez le nom du patient" value="<?php echo isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : ''; ?>">

        <label for="motif">Motif d'admission</label>
        <select id="motif" name="motif">
            <option value="Indifférent" <?php echo (isset($_SESSION['motif']) && $_SESSION['motif'] === 'Indifférent') ? 'selected' : ''; ?>>Indifférent</option>
            <?php
                // Connexion à la base de données
                include('php/connexion.php');

                // Récupération des données de la table 'Motifs' par ordre alphabétique
                $resultat = mysqli_query($connexion, "SELECT Libellé 
                                                    FROM Motifs 
                                                    ORDER BY Libellé ASC");

                // Affichage des options de la liste déroulante
                while ($row = mysqli_fetch_assoc($resultat)) {
                    echo "<option value='" . $row['Libellé'] . "' " . (isset($_SESSION['motif']) && $_SESSION['motif'] === $row['Libellé'] ? 'selected' : '') . ">" . $row['Libellé'] . "</option>";
                }

                // Fermer la connexion
                mysqli_close($connexion);
            ?>
        </select>
        
        <label for="pays">Pays</label>
        <select id="pays" name="pays">
            <option value="Indifférent" <?php echo (isset($_SESSION['pays']) && $_SESSION['pays'] === 'Indifférent') ? 'selected' : ''; ?>>Indifférent</option>
            <?php
                // Connexion à la base de données
                include('php/connexion.php');

                // Récupération des données de la table 'Pays' par ordre alphabétique
                $resultat = mysqli_query($connexion, "SELECT Libellé 
                                                    FROM Pays 
                                                    ORDER BY Libellé ASC");

                // Affichage des options de la liste déroulante
                while ($row = mysqli_fetch_assoc($resultat)) {
                    echo "<option value='" . $row['Libellé'] . "' " . (isset($_SESSION['pays']) && $_SESSION['pays'] === $row['Libellé'] ? 'selected' : '') . ">" . $row['Libellé'] . "</option>";
                }

                // Fermer la connexion
                mysqli_close($connexion);
            ?>
        </select>

        <label for="annee_debut">Année de naissance (Début)</label>

        <select id="annee_debut" name="annee_debut" onchange="updateYearFinOptions(this.value, 'annee_fin')">
            <option value="Indifférent" <?php echo (isset($_SESSION['annee_debut']) && $_SESSION['annee_debut'] === 'Indifférent') ? 'selected' : ''; ?>>Indifférent</option>
            <?php
                // Générer les années de l'année courante (2023) à 1920
                for ($annee_debut = date("Y"); $annee_debut >= 1920; $annee_debut--) {
                    echo "<option value='$annee_debut' " . (isset($_SESSION['annee_debut']) && $_SESSION['annee_debut'] == $annee_debut ? 'selected' : '') . ">$annee_debut</option>";
                }
            ?>
        </select>

        <label for="annee_fin">Année de naissance (Fin)</label>
        <select id="annee_fin" name="annee_fin" onchange="updateYearDebutOptions(this.value, 'annee_debut')">
            <option value="Indifférent" <?php echo (isset($_SESSION['annee_fin']) && $_SESSION['annee_fin'] === 'Indifférent') ? 'selected' : ''; ?>>Indifférent</option>
            <?php
                // Générer les années de l'année courante (2023) à 1920
                for ($annee_fin = date("Y"); $annee_fin >= 1920; $annee_fin--) {
                    echo "<option value='$annee_fin' " . (isset($_SESSION['annee_fin']) && $_SESSION['annee_fin'] == $annee_fin ? 'selected' : '') . ">$annee_fin</option>";
                }
            ?>
        </select>

        <button type="submit" name="rechercher">Rechercher</button>
    </form>
</div>

<div class="result-container">
    <div class="result-title">Résultats de la recherche</div>
        <?php
        // Quand on soumet le formulaire (en appuyant sur le bouton 'rechercher')
        if (isset($_POST['rechercher'])) {
            ob_start();
            include('php/recherche_patient.php');
            //ob_get_clean récupère les résultats de 'recherche_patient.php' et stockage des résultats dans la variable '$resultats'
            $resultats = ob_get_clean();
            echo $resultats;
        }
        ?>
    </div>
</div>

<script>
    $modif = false;

    function updateYearFinOptions(selectedValue, finId) {
        var finSelect = document.getElementById(finId);

        if ($modif == false){
            // Clear existing options
            finSelect.innerHTML = '';

            // Add default option
            var option = document.createElement('option');
            option.value = 'Indifférent';
            option.text = 'Indifférent';
            finSelect.add(option);

            // Add options based on the selected year in "année de naissance (début)"
            for (var i = selectedValue; i <= 2023; i++) {
                var option = document.createElement('option');
                option.value = i;
                option.text = i;
                finSelect.add(option);
            }
            $modif = true
        }
    }

    function updateYearDebutOptions(selectedValue, debutId) {
        var debutSelect = document.getElementById(debutId);

        if ($modif == false){// Clear existing options
            debutSelect.innerHTML = '';

            // Add default option
            var option = document.createElement('option');
            option.value = 'Indifférent';
            option.text = 'Indifférent';
            debutSelect.add(option);

            // Add options based on the selected year in "année de naissance (fin)"
            for (var i = selectedValue; i >= 1920; i--) {
                var option = document.createElement('option');
                option.value = i;
                option.text = i;
                debutSelect.add(option);
            }
            $modif=true
        }

    }
</script>


</body>
</html>

