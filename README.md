# Cône Pistache

Application Web de découverte de crèmeries

**Auteur :** Yevgeniy Kalachev  
**Cours :** Projet Web 1 (582-32W-MA) — Collège de Maisonneuve  
**Année :** 2026 | **Documentation :** 

- Site déployé : [Cône Pistache](https://e2595702.webdevmaisonneuve.ca/)
- Dépôt : [GitHub](https://github.com/yevkalachev/cone-pistache-mvc)

## 1. Présentation et fonctionnalités

Cône Pistache permet de découvrir des crèmeries, de consulter leurs renseignements et de rechercher des établissements selon différents critères. Les clients disposent d'un espace personnel et les propriétaires peuvent gérer leurs propres établissements.

### Visiteur
- Consulter la liste et les fiches des crèmeries, leurs images et leurs avis existants.
- Rechercher par nom, filtrer par ville et par saveur et trier les résultats.
- Utiliser la recherche dynamique, l'historique de recherche et le mode sombre.

### Client
- Créer un compte, se connecter, se déconnecter et gérer son profil.
- Ajouter ou retirer des crèmeries de ses favoris et consulter la page « Mes favoris ».
- Consulter ses commandes existantes, leur détail et leurs totaux.

### Propriétaire
- Se connecter avec un compte propriétaire préexistant.
- Consulter, créer, modifier et supprimer ses propres crèmeries.
- Renseigner l'adresse, sélectionner une province et une ville, et gérer une à trois images par crèmerie (URL ou téléversement).

## 2. Installation et exécution

### Prérequis
- PHP 8.1 ou supérieur (version minimale des dépendances verrouillées), avec PDO MySQL, Fileinfo et les extensions nécessaires au projet, dont mbstring.
- MySQL, MySQL Workbench ou phpMyAdmin.
- Composer et Git (ou une copie ZIP du projet).
- Un navigateur Web moderne.

### Installation locale
1. Cloner le projet ou extraire son archive, puis ouvrir son dossier racine.
   
   ```bash
   git clone https://github.com/yevkalachev/cone-pistache-mvc.git
   cd cone-pistache-mvc
   composer install
   ```
2. Démarrer MySQL. Dans Workbench, exécuter d'abord `cone_pistache.sql` pour créer le schéma, puis sélectionner la base `cone_pistache` et exécuter `cone_pistache_data.sql` pour charger les données initiales. Importer une seule fois dans une base vide.
3. Adapter les paramètres de connexion dans `models/CRUD.php` à l'environnement local. Ne pas publier de mots de passe. Dans `config.php`, conserver `BASE` à une chaîne vide et `ASSET` à `/public` pour une installation à la racine.
4. Depuis le dossier racine, démarrer le serveur PHP :

   ```bash
   php -S localhost:8000 router.php
   ```
5. Ouvrir [http://localhost:8000/](http://localhost:8000/).

### Déploiement sur WebDev
Le serveur Apache utilise `.htaccess` pour diriger les routes vers `index.php`. Transférer les fichiers nécessaires, configurer la connexion à la base attribuée et vérifier les chemins publics et les permissions du dossier de téléversement.

Dans phpMyAdmin, sélectionner la base attribuée puis importer, lors d'une installation neuve, les versions adaptées à WebDev : `cone_pistache_webdev.sql`, puis `cone_pistache_data_webdev.sql` (fournies séparément). Ne pas réimporter les données sur une base active sans sauvegarde ni nécessité.

## 3. Architecture et API

### Technologies
PHP orienté objet, architecture MVC, PDO/MySQL, Twig 3.30, Composer et chargement automatique PSR-4, HTML, CSS (conventions BEM), JavaScript natif, Git et MySQL Workbench.

### Organisation des fichiers

| Emplacement | Rôle |
| --- | --- |
| `controllers/` | Traitement des requêtes, actions et réponses |
| `models/` | Accès aux données et opérations PDO |
| `views/` | Gabarits Twig et affichage des pages |
| `providers/` | Authentification, validation et rendu |
| `routes/` | Définition et distribution des routes |
| `public/` | Styles, scripts, images, polices et téléversements |
| `vendor/` | Dépendances installées par Composer |
| `config.php` | Constantes de chemins |
| `index.php` | Point d'entrée de l'application |
| `router.php`, `.htaccess` | Routage local et Apache |
| `cone_pistache.mwb` | Modèle de données Workbench |
| Fichiers `.sql` | Structure et données initiales |

### API et requêtes dynamiques

| Méthode et route | Fonction |
| --- | --- |
| GET `/api/stores` | Recherche et filtrage des crèmeries. Paramètres : `search`, `city_id`, `sort` (`name`, `rating`, `newest`), `categories[]`. |
| POST `/api/cities` | Reçoit `province_id` en JSON ; retourne `city_ids`. |
| POST `/api/account/password/validate` | Reçoit `password` en JSON ; valide une longueur de 8 à 20. Réponse 200 ou 422. |
| POST `/shops/{id}/favorites` | Ajoute un favori (client connecté, jeton CSRF). |
| POST `/shops/{id}/favorites/delete` | Retire un favori (client connecté, jeton CSRF). |

Les formulaires de favoris acceptent une soumission classique avec redirection, ou une requête demandant une réponse JSON. La documentation technique de l'API présente les entrées, sorties et erreurs de manière plus détaillée.

## 4. Démonstration et limitations

### Démonstration
- Client : créer un compte à partir de la page d'inscription ou utiliser un compte de démonstration existant, par exemple `yev@email.com`.
- Propriétaire : utiliser le compte de démonstration Jean Tremblay (`jean@example.com`), sous réserve de sa présence dans la base importée.
- Les mots de passe de démonstration doivent être confirmés et communiqués séparément, jamais dans le dépôt.

### Limitations connues
- La configuration actuelle conserve les paramètres de connexion dans `models/CRUD.php`. Ce choix est conservé pour la remise; à terme, externaliser les secrets, protéger les fichiers de configuration et remplacer tout identifiant exposé avant une mise en production.
- La publication d'avis (T11) a été annulée dans le backlog de travail. La consultation des avis existants reste disponible. La conformité finale à cette exigence initiale reste à confirmer.
- Les commandes existantes sont consultables; le panier et la création de commandes ne sont pas pris en charge.
- Les catégories de saveurs proviennent des produits existants; une crèmerie nouvellement créée sans produit n'apparaît pas lorsqu'un filtre de saveur est actif. Il n'existe pas de gestion des produits dans le formulaire propriétaire.
- Le filtre de proximité, la confirmation du mot de passe et certaines améliorations dynamiques des images ne sont pas intégrés comme fonctionnalités finalisées.
- Certains comptes de démonstration importés peuvent nécessiter un profil client associé (cas observé avec Marie Dubois). Vérifier la cohérence des données avant la démonstration.
- La validation de la longueur du mot de passe côté serveur utilise une longueur en octets; les caractères multioctets peuvent donc donner une différence avec la validation côté navigateur.

### État de validation
Les fonctionnalités principales ont été vérifiées progressivement avec l'utilisateur, qui a confirmé le fonctionnement du déploiement. Une réinstallation complète à partir d'une base vide, un contrôle d'accessibilité exhaustif et une vérification croisée avec un second propriétaire ne sont pas établis comme validés. Ce document n'annonce pas de nouveaux tests.

Ce projet est réalisé dans un contexte pédagogique. La documentation technique finale détaillera l'installation, la base de données, les choix de conception et les limitations.
