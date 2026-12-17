# Avionix

Application web de gestion des opérations aériennes, réalisée en équipe dans le cadre du BTS SIO. Ce dépôt personnel conserve une version du projet collectif.

## Du mouvement à l’équipage

Un mouvement relie un avion à des aéroports de départ et d’arrivée. Le modèle de l’avion détermine les rôles nécessaires dans l’équipage. L’application permet de consulter les personnels, de gérer leurs affectations et de suivre les retards.

## Fonctionnalités

- **Tableau de bord** — indicateurs sur la flotte, les aéroports, les mouvements et le personnel.
- **Flotte** — gestion des modèles et des avions.
- **Opérations** — suivi des mouvements, des aéroports et des retards.
- **Équipages** — personnel navigant technique et commercial, langues, rôles et affectations.
- **Utilisateurs** — connexion et profils administrateur, gestionnaire et consultation.

## Ma contribution

J’ai notamment travaillé sur le tableau de bord et ses compteurs. Le contrôleur d’accueil interroge les modèles pour rassembler les indicateurs affichés dans la vue.

## Architecture

Le projet utilise PHP, PDO, MySQL, HTML, CSS et JavaScript. Le fichier `index.php` sert de point d’entrée et dirige les requêtes vers les contrôleurs.

| Dossier | Contenu |
| --- | --- |
| `controllers/` | Traitement des actions |
| `models/` | Accès aux données |
| `views/` | Pages et formulaires |
| `config/` | Connexion PDO, sessions et fonctions communes |
| `public/` | Styles, scripts, polices et images |
| `bdd/` | Schéma relationnel des 14 tables |

## Installation locale dans un nouveau clone

1. Installer PHP avec PDO MySQL, MySQL 8 et Apache. Avec Laragon, placer le projet dans `www/avionix` et démarrer les services.
2. Dans phpMyAdmin, créer une **base vide** nommée `avionix_test` en utf8mb4. Si elle existe déjà, choisir un autre nom et adapter la configuration.
3. Sélectionner la nouvelle base et importer `bdd/schema.sql`. Ce script crée les tables, les index et les relations sans importer les données du projet.
4. Si `config/config.php` est absent, copier `config/config.example.php` sous ce nom. Renseigner les paramètres de connexion à la base de test.
5. Pour le premier accès, ajouter dans `utilisateur` un compte fictif avec un nom, un prénom, une adresse e-mail unique, le profil `admin` et un hachage produit localement avec `password_hash($motDePasse, PASSWORD_DEFAULT)` dans la colonne `mot_de_passe`.
6. Ouvrir [Avionix en local](http://localhost/avionix/) et se connecter avec le compte de test.

Les référentiels sont vides au départ. Prévoir des données fictives pour tester les parcours de gestion. Les exports originaux, la configuration privée et les documents de travail restent hors du dépôt.

## Crédits

Projet collectif · BTS SIO · ESUPEC Cholet  
Version personnelle de [Gabin Genais](https://github.com/Gabin-Gns). Les contributions des membres de l’équipe sont identifiées dans les fichiers sources.