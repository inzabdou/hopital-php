    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hopital : Fiche patient</title>
        <link rel="stylesheet" href="../styles/style2.css">   
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> 
    </head>
    <?php

    /***************************************************
    ** Fichier : fiche_patient.php                    **
    ****************************************************
    ** Date de début développement : 29/11/2023       **
    ****************************************************
    ** Historique :                                   **
    ** 30/11/2023 -> Modification de l'ID URL onclic  **
    **            -> Ajout condition sécurité sociale **
    ** 13/12/2023 -> Ajout boutons chargement fichiers**
                -> Link de l'image grâce à la BDD   **
                -> Récupération de la dernière image**
    ****************************************************/

    // Connexion à la BDD
    include('connexion.php');

    // Ajout des fonctions
    include('ressources_communes.php');

    // Traitement du formulaire d'ajout de fichier
    include('script_maj_nom.php');

    // Récupération de l'identifiant du patient depuis l'URL
    $patient_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    $sql_last_img = mysqli_query($connexion, "SELECT LB_NOM 
                                            FROM fichiers
                                            WHERE ID_PATIENT = $patient_id AND LB_TYPE='Media'
                                            ORDER BY STR_TO_DATE(DT_CHARGEMENT, '%d/%m/%Y %H:%i:%s') DESC
                                            LIMIT 1;");

    $row1 = mysqli_fetch_assoc($sql_last_img);

    if (isset($error_message)) {
        echo $error_message;
    }

    $img_name = isset($row1['LB_NOM']) ? $row1['LB_NOM'] : null;

    $total_patients = getTotalPatients($connexion);

    // Ajustement de l'id 
    //Si on dépasse le nb total de patient après avoir appuyé sur "Suivant"
    if ($patient_id > $total_patients){
        $patient_id = 1;
        header("Location: fiche_patient.php?id=$patient_id");
        exit;
    // Ou si on atteint l'id=0 en appuyant sur "Précédent"
    } elseif ($patient_id < 1){
        $patient_id = $total_patients;
        header("Location: fiche_patient.php?id=$patient_id");
        exit;
    }

    $row1 = getPatientByCode($patient_id, $connexion);
    ?>

    <div class=container>
        <div class=header>
            <div class=img>
                <?php    
                echo "<img src='../img/{$patient_id}/{$img_name}'/>";
                ?>
            </div>
            <div class=infos>
            <?php
                echo '<h1>' . $row1['Nom'] . ' ' . $row1['Prénom'] . '</h1>';
                echo '<h3> Identifiant : ' . $row1['Code'] . '</h3>';
                
            ?>
            </div>
        </div>

        <!-- Bouton téléchargement média -->
        <form action="chargement_fichier.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="type_fichier" id="type_fichier" value="Media">
            <label for="chargement_media" class="media">
                Ajouter un média
            </label>
            <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
            <input id="chargement_media" type="file" name="chargement_fichier" />
            <input type="submit" value="Charger" />
        </form>


        <div class="patient-card">
            <?php
            // Affichage des informations
            if ($row1) {
                // Condition pour le numéro de sécurité sociale
                if ($row1['Numéro_SécSoc'] == 0) {
                    echo '<p><b> Numéro de sécurité sociale : </b>Pas de sécurité sociale</p>';
                } else {
                    echo '<p><b> Numéro de sécurité sociale : </b>' . $row1['Numéro_SécSoc'] . '</p>';
                }
                echo '<p><b> Sexe : </b>' . $row1['LB_SEXE'] . '</p>';
                echo '<p><b> Date de naissance : </b>' . $row1['Date_Naiss'] . '</p>';
                echo '<p><b> Origine : </b>' . $row1['LB_PAYS'] . '</p>';
                echo '<div class="separator-line"></div>';
                echo "<p><b> Motif de l'entrée : </b>" . $row1['LB_MOTIF'] .'</p>';
                echo "<p><b> Date de première entrée à l'hôpital : </b>" . $row1['Date_1_entrée'] . '</p>'; 
            } else {
                echo '<p><b>Aucune information trouvée pour ce patient.</b></p>';
            }
            ?>
        </div>

        <!-- Bouton transférer patient -->
        <div class="transfer-button">
            <form action="transferer_patient.php" method="get">
                <!-- On transmet l'id du patient pour pré-remplissage -->
                <input type="hidden" name="id" value="<?= $patient_id ?>">
                <button type="submit">Transférer le patient</button>
            </form>
        </div>

        <!-- Boutons de navigation -->
        <div class="navigation-buttons">
            <!-- Bouton Précédent -->
            <button onclick="window.location.href='fiche_patient.php?id=<?php echo ($patient_id - 1); ?>'">Précédent</button>

            <!-- Bouton Suivant -->
            <button onclick="window.location.href='fiche_patient.php?id=<?php echo ($patient_id + 1); ?>'">Suivant</button>

        </div>
        <!-- Bouton téléchargement prescription -->
        <div class="divprescription">
            <form action="chargement_fichier.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="type_fichier" id="type_fichier" value="Prescription">
                <label for="chargement_prescription" class="prescription">
                    Ajouter une prescription
                </label>
                <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                <input id="chargement_prescription" type="file" name="chargement_fichier" />
            </form>
            <button class='derniere_prescription' onclick="consulterDernierePrescription()">Consulter la dernière prescription</button>
            <script>
                $(document).ready(function() {
                    // Lorsqu'un fichier est sélectionné, soumettez automatiquement le formulaire
                    $('#chargement_prescription').change(function() {
                        $(this).closest('form').submit();
                    });
                });
                function consulterDernierePrescription() {
                    // Récupérez l'ID du patient depuis l'URL ou une autre source
                    var patientId = <?php echo $patient_id; ?>;

                    // Construisez l'URL de la nouvelle page
                    var newPageUrl = "consulter_prescription.php?id=" + patientId;

                    // Ouvrez le nouvel onglet avec l'URL
                    window.open(newPageUrl, '_blank');
                }
            </script>
        </div>
    </div>
    

    <!-- Bouton retour menu -->
    <button class="back-to-menu" onclick="window.location.href='../index.php'">Menu</button>

    <?php
    // Fermer la connexion
    mysqli_close($connexion);
    ?>

    </html>