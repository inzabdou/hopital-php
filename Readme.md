# Hôpital – Gestion des patients

**Description**
Application web en PHP/MySQL pour la gestion des patients d’un hôpital.
Permet de :

* Rechercher des patients selon différents critères (nom, motif, pays, année de naissance).
* Afficher la fiche complète d’un patient.
* Ajouter et consulter des médias (images) et prescriptions (PDF).
* Naviguer facilement entre les patients.
* Transférer un patient vers un hôpital choisi, avec génération automatique d’un PDF de demande de transfert.
* Sélection dynamique des hôpitaux par département via l’API publique `osm-france-healthcare`.

**Technologies utilisées**

* PHP 8+
* MySQL
* HTML / CSS (`style.css` et `style2.css`)
* JavaScript / jQuery (uniquement pour amélioration UX, pas obligatoire pour le fonctionnement principal)
* TCPDF pour la génération des PDF

**Structure du projet**

```
/php                 -> scripts PHP (connexion, recherche, fiche patient, transfert patient, export PDF, chargement de fichiers)
/img                 -> dossiers patients contenant médias et prescriptions
/styles              -> fichiers CSS pour l’interface
hopital_php.sql      -> script SQL pour créer la base et insérer les données
/tcpdf               -> bibliothèque TCPDF pour générer les PDF
```

**Fonctionnalités principales**

1. Recherche dynamique de patients.
2. Affichage détaillé de la fiche patient.
3. Upload et consultation de médias et prescriptions.
4. Visualisation du dernier média et de la dernière prescription.
5. Navigation “Précédent / Suivant” entre les patients.
6. Transfert d’un patient vers un hôpital choisi dans un département sélectionné.
7. Génération d’un PDF de demande de transfert incluant les informations du patient et de l’hôpital.
8. Liste des hôpitaux récupérée automatiquement via l’API publique `osm-france-healthcare` pour le département choisi.

**Installation**

1. Cloner le dépôt :

```bash
git clone https://github.com/inzabdou/hopital-php.git
```

2. Importer `hopital_php.sql` dans votre serveur MySQL.
3. Modifier `php/connexion.php` avec vos identifiants MySQL.
4. Lancer le projet via un serveur local (ex. XAMPP, MAMP, WAMP).
5. S’assurer que le dossier `/tcpdf/` est présent pour la génération des PDF.

**Remarques**

* Les fichiers sont stockés dans `/img/{id_patient}/`.
* Les prescriptions doivent être des fichiers PDF.
* Les IDs des fichiers sont actuellement gérés manuellement dans la BDD (`ID_FICHIER`).
* La sélection du département recharge la page pour récupérer la liste des hôpitaux correspondante.
* La génération du PDF de transfert se fait uniquement après avoir sélectionné un hôpital valide.