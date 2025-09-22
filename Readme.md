# Hôpital – Gestion des patients

**Description**
Application web en PHP/MySQL pour la gestion des patients d’un hôpital.
Permet de :

* Rechercher des patients selon différents critères (nom, motif, pays, année de naissance).
* Afficher la fiche complète d’un patient.
* Ajouter et consulter des médias (images) et prescriptions (PDF).
* Naviguer facilement entre les patients.

**Technologies utilisées**

* PHP 8+
* MySQL
* HTML / CSS (style.css et style2.css)
* JavaScript / jQuery

**Structure du projet**

```
/php                 -> scripts PHP (connexion, recherche, fiche patient, chargement de fichiers)
/img                 -> dossiers patients contenant médias et prescriptions
/styles              -> fichiers CSS pour l’interface
hopital_php.sql      -> script SQL pour créer la base et insérer les données
```

**Fonctionnalités principales**

1. Recherche dynamique de patients.
2. Affichage détaillé de la fiche patient.
3. Upload de médias et prescriptions.
4. Visualisation du dernier média et prescription.
5. Navigation “Précédent / Suivant” entre les patients.

**Installation**

1. Cloner le dépôt :

```bash
git clone https://github.com/inzabdou/hopital-php.git
```

2. Importer `hopital_php.sql` dans votre serveur MySQL.
3. Modifier `php/connexion.php` avec vos identifiants MySQL.
4. Lancer le projet via un serveur local (ex. XAMPP, MAMP, WAMP).

**Remarques**

* Les fichiers sont stockés dans `/img/{id_patient}/`.
* Les prescriptions doivent être des fichiers PDF.
* Les IDs des fichiers sont actuellement gérés manuellement dans la BDD (`ID_FICHIER`).


