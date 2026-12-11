# Travaux pratiques — PHP & MySQL

Ce dépôt présente six travaux pratiques de développement web dynamique. Tous les ateliers sont accessibles sur la branche `main`, chacun dans son dossier. Chaque atelier est également disponible sur une branche séparée.

## Liste des travaux pratiques

| TP | Branche | Fonctionnalités |
| --- | --- | --- |
| 01 — CRUD | [`tp-crud`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-crud) | Ajouter, rechercher, modifier et supprimer des contacts dans MySQL. |
| 02 — CAPTCHA | [`tp-captcha`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-captcha) | Vérifier un calcul généré aléatoirement et conservé en session. |
| 03 — Chat | [`tp-chat`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-chat) | Publier et consulter des messages horodatés dans un salon. |
| 04 — Formulaire | [`tp-formulaire`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-formulaire) | Valider une inscription et afficher un récapitulatif sécurisé. |
| 05 — Session | [`tp-session`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-session) | Se connecter, accéder à un espace privé et se déconnecter. |
| 06 — Upload | [`tp-upload`](https://github.com/zinebsaadeddine11/TP-PHP/tree/tp-upload) | Envoyer, télécharger et supprimer des fichiers après validation. |

## Aperçu des interfaces

### TP 01 — CRUD

![Gestion des contacts : ajout et recherche](screenshots/crud.png)

### TP 02 — CAPTCHA

![Formulaire avec vérification par calcul](screenshots/captcha.png)

### TP 03 — Chat

![Salon de discussion et formulaire de message](screenshots/chat.png)

### TP 04 — Formulaire

![Formulaire d'inscription](screenshots/formulaire.png)

### TP 05 — Session

**Connexion**

![Formulaire de connexion](screenshots/session-connexion.png)

**Espace membre**

![Espace membre après connexion](screenshots/session-espace-membre.png)

### TP 06 — Upload

![Envoi et liste de fichiers](screenshots/upload.png)

## Prérequis

- XAMPP avec Apache et PHP 8.0 ou supérieur.
- MySQL/MariaDB pour le TP CRUD ; les autres ateliers ne nécessitent pas de base de données.
- Les extensions PHP habituelles de XAMPP : `mbstring`, `fileinfo` et `pdo_mysql` pour le CRUD.

## Installation et lancement

1. Cloner le dépôt dans le dossier `htdocs` de XAMPP :

   ```bash
   git clone https://github.com/zinebsaadeddine11/TP-PHP.git
   ```

2. Démarrer Apache dans le panneau de contrôle XAMPP, puis ouvrir [http://localhost/TP-PHP/](http://localhost/TP-PHP/).

3. Choisir un atelier sur la page d'accueil. Pour le CRUD, suivre aussi la configuration ci-dessous.

Il est aussi possible de consulter un seul atelier sur sa branche, par exemple avec `git switch tp-crud` depuis le dossier `TP-PHP`. Utiliser `git switch main` pour revenir à tous les ateliers.

### Configuration du CRUD

1. Démarrer MySQL dans XAMPP et ouvrir [phpMyAdmin](http://localhost/phpmyadmin/).
2. Importer le fichier `crud/base.sql` depuis l'onglet **Importer**. Il crée la base `tp_php_crud` et la table `contacts`.
3. Si nécessaire, adapter les identifiants de connexion dans `crud/config.php` (par défaut : utilisateur `root`, mot de passe vide).

### Compte de démonstration — Session

Pour le TP Session, utiliser l'identifiant `etudiant` et le mot de passe `TPphp2026!`.

### Stockage — Chat et Upload

Le chat enregistre ses messages dans `chat/data/` ; les fichiers envoyés sont enregistrés dans `upload/data/`. PHP doit pouvoir écrire dans ces dossiers. Les données créées pendant l'utilisation sont ignorées par Git.
