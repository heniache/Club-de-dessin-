# Draw'It — Plateforme de concours de dessin

Application web de gestion de concours de dessin. Elle permet aux clubs d'organiser des compétitions, de soumettre des dessins, de les évaluer et d'afficher les résultats.

## Gestion des Utilisateurs & Rôles

L'accès est segmenté via une authentification sécurisée (hachage des mots de passe) et un système de sessions :

    Admin / Directeur / Président : Gestion des clubs, des adhérents et paramétrage des concours.

    Compétiteur : Soumission de dessins via upload d'images.

    Évaluateur : Système de notation de 0 à 20.

## Cycle de vie des Concours

Les concours suivent un flux logique strict pour garantir l'équité :

    Pas commencé : Préparation.

    En cours : Soumissions ouvertes.

    Attente : Fin des soumissions, préparation du jury.

    Évalué : Notation par les juges.

    Résultat : Publication du classement final.

    Note : Le système gère des concours saisonniers uniques (Printemps, Été, Automne, Hiver) par année.

## Stack technique

- **Backend** : PHP 8.2, SQL
- **Frontend** : HTML / CSS / JavaScript
- **Infra** : Docker (Apache, SQL, phpMyAdmin), déploiment sur AZURE

## Lancement avec Docker

```bash
docker-compose up --build
```

Application http://localhost:8080
phpMyAdmin http://localhost:8081

## Structure des dossiers

/app
/public
/template

📂 app/

Ce dossier contient la logique principale de l’application.

On y trouve :

Les contrôleurs (gestion des requêtes utilisateur)
Les modèles (interaction avec la base de données)
Les fichiers de configuration
Les classes PHP

C’est le cœur du site : tout ce qui traite les données et la logique métier.

Ces fichiers ne contiennent pas de logique PHP et sont utilisés pour le design et l’interactivité du site.

📂 public/

Ce dossier est le point d’entrée du site web.

Il contient :

Le fichier index.php
Les fichiers accessibles directement via le navigateur

C’est le seul dossier qui est exposé publiquement sur le serveur.

il contient aussi

asset/

Ce dossier contient toutes les ressources statiques utilisées par le site :

Fichiers CSS
Fichiers JavaScript
Images
Polices

📂 template/

Ce dossier contient les templates du site.

On y trouve :

Les layouts (header, footer, menu…)
