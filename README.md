# Application Web de Chat en Temps Réel (Réseau Local)

## Description du Projet

Ce projet consiste en le développement d'une application web de chat multi-client, conçue pour faciliter la communication instantanée et sécurisée entre utilisateurs au sein d'un réseau local. L'application permet à tout client de se connecter, de s'inscrire ou de se loguer, puis d'échanger des messages avec d'autres utilisateurs via une interface conviviale.

Développée dans le cadre d'un stage, cette application met en œuvre une architecture client/serveur robuste et utilise des technologies web standards pour offrir une expérience de chat fluide et performante.

## Fonctionnalités Clés

L'application offre les fonctionnalités suivantes :

- **Gestion de la Base de Données (`chat_app_db`) :**
  - Conception de trois tables pour gérer les utilisateurs, les messages et les conversations.
- **Authentification et Gestion de Compte :**
  - **Page de Connexion :** Permet aux utilisateurs de se loguer à leur compte existant.
    - Gestion des erreurs de mot de passe incorrect pour garantir la sécurité.
  - **Page d'Inscription :** Permet aux utilisateurs de créer un nouveau compte.
    - Validation de l'unicité du nom d'utilisateur (affichage d'un message d'erreur si le nom d'utilisateur est déjà pris).
    - Attribution d'une photo de profil par défaut si l'utilisateur n'en choisit pas une.
    - Confirmation de la création de compte.
- **Interface des Conversations :**
  - Affichage de l'ensemble des conversations de l'utilisateur.
  - Barre de recherche pour trouver d'autres utilisateurs via leur nom.
  - Option de déconnexion.
- **Interface de Chat (Page des Chats) :**
  - Affichage des messages envoyés et reçus avec un destinataire spécifique.
  - Indication du statut "last seen" (dernière activité) pour informer l'utilisateur de la disponibilité de son correspondant.
  - Flèche de retour pour naviguer vers la page des conversations.
- **Expérience Utilisateur :**
  - Interface intuitive et conviviale grâce à Bootstrap et jQuery.

## Architecture Client/Serveur

L'application est basée sur une architecture client/serveur classique, optimisée pour un réseau local.

- **Serveur :**
  - Gère les interactions entre les utilisateurs.
  - Valide les informations d'authentification (vérification de l'existence du compte et du mot de passe).
  - _(Optionnel : Si tu avais une interface serveur dédiée, tu peux ajouter ici : "Dispose d'une interface serveur affichant les clients connectés et leurs statuts.")_
- **Client :**
  - Chaque utilisateur se connecte au serveur et interagit via son interface web.
  - Envoie des requêtes au serveur pour l'authentification et l'échange de messages.

### Avantages de cette architecture (dans le contexte du projet) :

- **Unicité et sécurité de l'information :** Toutes les données de chat sont centralisées sur le serveur MySQL.
- **Gestion centralisée :** Facilite la maintenance et les mises à jour.
- **Fiabilité et Évolutivité :** Permet une gestion efficace de multiples clients.

## Technologies Utilisées

Ce projet a été développé en utilisant la stack technique suivante :

- **Front-end :**
  - `HTML5` : Structure des pages web.
  - `CSS3` : Mise en forme et style de l'interface.
  - `Bootstrap` : Framework CSS pour un design responsif et moderne.
  - `JavaScript` : Interactivité côté client, gestion du temps réel.
  - `jQuery` : Bibliothèque JavaScript pour simplifier les manipulations DOM et les requêtes AJAX.
- **Back-end :**
  - `PHP` : Langage de script côté serveur pour la logique métier et l'interaction avec la base de données.
  - `Apache` (via XAMPP) : Serveur web pour l'exécution des scripts PHP et la diffusion des pages.
- **Base de Données :**
  - `MySQL` : Système de gestion de base de données relationnelle (`chat_app_db`) pour le stockage des utilisateurs et des messages.
- **Outils de Développement :**
  - `Visual Studio Code (VS Code)` : Éditeur de code.
  - `XAMPP` : Environnement de développement local (Apache, MySQL, PHP).
  - `StarUML` : Outil de modélisation UML pour la conception du système (Diagrammes de Cas d'Utilisation, de Classes, de Séquences, etc.).

## Installation et Démarrage

Pour déployer et tester l'application sur votre machine locale :

1.  **Prérequis :**
    - Assurez-vous d'avoir un environnement WAMP, MAMP ou XAMPP installé et configuré (avec Apache et MySQL en cours d'exécution).
2.  **Cloner le Dépôt :**
    ```bash
    git clone https://github.com/votre_nom_utilisateur/Application-Web-de-chat.git
    ```
3.  **Placement des Fichiers :**
    - Copiez le dossier du projet (`Application-Web-de-chat`) dans le répertoire `htdocs` (pour XAMPP/MAMP) ou `www` (pour WampServer) de votre serveur local.
    - Exemple : `C:\xampp\htdocs\Application-Web-de-chat`
4.  **Configuration de la Base de Données :**
    - Accédez à `http://localhost/phpmyadmin` dans votre navigateur.
    - Créez une nouvelle base de données avec le nom **`chat_app_db`**.
    - Importez le fichier SQL de la base de données (il devrait être dans le dossier `sql/` du projet, par exemple `sql/chat_app_db.sql`) dans cette nouvelle base.
    - **Mettez à jour les informations de connexion à la base de données** dans le fichier `dbconnec.php` pour correspondre à votre configuration locale (`hôte: localhost`, `utilisateur: root`, `mot de passe: ""`, `db_name: chat_app_db`).
5.  **Lancement de l'Application :**
    - Ouvrez votre navigateur web et accédez à l'URL suivante : `http://localhost/Application-Web-de-chat/`
    - Vous devriez arriver sur la page d'inscription/connexion.

## Modélisation UML

La conception du système a été guidée par une approche de modélisation UML, permettant de structurer l'architecture et les interactions. Les diagrammes suivants ont été élaborés et sont disponibles ci-dessous ou dans le dossier `docs/` :

- **Tables de la Base de Données :**
  - ![Tables de la Base de Données](docs/database_tables.png)
- **Diagramme de Cas d'Utilisation :**
  - ![Diagramme de Cas d'Utilisation](docs/use_case_diagram.png)
- **Diagramme de Classes :**
  - ![Diagramme de Classes](docs/class_diagram.png)

## Captures d'Écran

Voici quelques aperçus de l'application en fonctionnement, illustrant les différentes interfaces et fonctionnalités :

- **Page de Connexion :**
  - ![Page de Connexion](screenshots/login_page.png)
- **Erreur de Mot de Passe :**
  - ![Erreur de Mot de Passe](screenshots/password_error.png)
- **Page d'Inscription :**
  - ![Page d'Inscription](screenshots/signup_page.png)
- **Erreur de Nom d'Utilisateur Utilisé :**
  - ![Erreur de Nom d'Utilisateur Utilisé](screenshots/username_error.png)
- **Validation de la Création de Compte :**
  - ![Validation de la Création de Compte](screenshots/account_creation_success.png)
- **Page des Conversations et Barre de Recherche :**
  - ![Page des Conversations](screenshots/conversations_page.png)
- **Page de Chat (Messages et "Last Seen") :**
  - ![Page de Chat](screenshots/chat_messages_and_last_seen.png)
- **Flèche de Retour :**
  - ![Flèche de Retour](screenshots/back_arrow.png)

## Auteur

**[YASSINE SALMI]**

`https://www.linkedin.com/in/yassine-salmi`
