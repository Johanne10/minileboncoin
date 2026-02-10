# MiniLeboncoin
  
Cette application permet à des utilisateurs de publier des annonces, avec une validation par un administrateur avant publication.



## Présentation du projet

MiniLeboncoin est une application web inspirée du site Leboncoin.  
Les utilisateurs peuvent créer un compte, publier des annonces et gérer leurs propres contenus.  
Un administrateur dispose d’une interface dédiée pour modérer les annonces avant leur mise en ligne.



## Fonctionnalités

### Utilisateurs
- Inscription et connexion
- Authentification sécurisée
- Gestion des rôles (ROLE_USER, ROLE_ADMIN)

### Annonces
- Création d’annonces par les utilisateurs connectés
- Consultation des annonces personnelles
- Modification et suppression de ses propres annonces
- Statut des annonces : en attente ou publiée
- Affichage public uniquement des annonces publiées

### Administration
- Compte administrateur distinct
- Interface de modération des annonces
- Publication et dépublication des annonces



## Technologies utilisées

- PHP 8
- Symfony 6
- Doctrine ORM
- Twig
- Bootstrap 5
- MySQL (via Wamp)
- Git et GitHub

## AUTRE

Je voulais faire une meilleure page d'acceuil avec les annonces publiées, une barre de recherche et les différentes annonces avec les catégories mais j'ai rencontré des difficultés dans ma gestion des authentifications et des gestions des routes entre elles. Je me suis un peu perdue dans ma structure car je n'avais de plan concret quand je me suis lancée dans le projet.


