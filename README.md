# Cône Pistache

Application Web de découverte de crèmeries

**Auteur :** Yevgeniy Kalachev  
**Cours :** Projet Web 1 (582-32W-MA) — Collège de Maisonneuve  
**Année :** 2026 | **Documentation :** T17.2.5, actualisée après T18 et T19 — 17 décembre 2026

- Site déployé : [Cône Pistache](https://e2595702.webdevmaisonneuve.ca/)
- Dépôt : [GitHub](https://github.com/yevkalachev/cone-pistache-mvc)

## 1. Présentation et fonctionnalités

Cône Pistache permet de découvrir des crèmeries, de consulter leurs renseignements et leurs produits, et de rechercher des établissements selon différents critères. Les clients disposent d'un espace personnel pour gérer leurs favoris et passer des commandes. Les propriétaires peuvent gérer leurs propres établissements.

### Visiteur
- Consulter la liste et les fiches des crèmeries, leurs images et leurs avis existants.
- Consulter les produits proposés par chaque crèmerie, leurs descriptions et leurs prix.
- Rechercher par nom, filtrer par ville et par saveur et trier les résultats.
- Utiliser la recherche dynamique, l'historique de recherche et le mode sombre.

### Client
- Créer un compte, se connecter, se déconnecter et gérer son profil.
- Ajouter ou retirer des crèmeries de ses favoris et consulter la page « Mes favoris ».
- Passer une commande depuis la fiche d'une crèmerie en choisissant les quantités de produits.
- Visualiser les sous-totaux et le total estimé avant de confirmer la commande.
- Consulter la page « Mes commandes », les détails, les quantités, les prix et les totaux.
- Annuler ses commandes en attente, puis supprimer définitivement ses commandes annulées après confirmation.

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

### Module de commandes (T18 et T19)

| Fichier ou dossier | Rôle |
| --- | --- |
| `models/Product.php` | Accès aux produits d'une crèmerie |
| `models/Order.php` | Historique, détails, création, annulation et suppression des commandes |
| `controllers/ShopController.php` | Chargement des produits sur la fiche de la crèmerie |
| `controllers/OrderController.php` | Traitement des actions liées aux commandes du client |
| `routes/web.php` | Routes du module de commandes |
| `views/shop/show.php` | Catalogue des produits et accès au formulaire |
| `views/order/create.php` | Formulaire de commande |
| `views/order/index.php`, `views/order/show.php` | Historique et détails |
| `public/js/order.js` | Calcul dynamique des sous-totaux et du total |
| `public/css/style_order.css`, `style_shop_detail.css`, `style.css` dans `public/css/` | Présentation des commandes, des produits et harmonisation des boutons |

Pages principales : `/shops/{id}` (fiche), `/shops/{id}/order` (formulaire), `/orders` (historique) et `/orders/{id}` (détails). Les actions de création, d'annulation et de suppression sont traitées côté PHP via les routes déclarées dans `routes/web.php`.

Les tables existantes sont réutilisées : `shops`, `product`, `orders` et `product_has_orders`. La création enregistre la commande et ses lignes dans une transaction SQL. Les prix unitaires sont récupérés depuis la base de données et conservés dans les lignes de commande. JavaScript fournit un aperçu des montants; les totaux de l'historique et des détails sont calculés à partir des quantités et prix enregistrés.

| Statut | Actions disponibles pour le client concerné |
| --- | --- |
| En attente | Consulter les détails et annuler |
| Annulée | Consulter les détails et supprimer définitivement |
| Payée | Consulter les détails |

Le modèle vérifie l'identifiant du client et le statut avant l'annulation ou la suppression. La suppression définitive retire les lignes associées et la commande dans une transaction SQL. Une commande annulée reste dans l'historique tant qu'elle n'est pas supprimée.

## 4. Démonstration et limitations

### Démonstration
- Client : créer un compte à partir de la page d'inscription ou utiliser un compte de démonstration existant, par exemple `yev@email.com`.
- Propriétaire : utiliser le compte de démonstration Jean Tremblay (`jean@example.com`), sous réserve de sa présence dans la base importée.
- Les mots de passe de démonstration doivent être confirmés et communiqués séparément, jamais dans le dépôt.
- Démonstration des commandes : se connecter en tant que client, ouvrir une crèmerie, cliquer sur « Passer une commande », sélectionner des quantités, vérifier les montants et confirmer. Ouvrir « Mes commandes », consulter les détails, annuler une commande en attente puis supprimer une commande annulée de démonstration.

### Limitations connues
- La configuration actuelle conserve les paramètres de connexion dans `models/CRUD.php`. Ce choix est conservé pour la remise; à terme, externaliser les secrets, protéger les fichiers de configuration et remplacer tout identifiant exposé avant une mise en production.
- La publication d'avis (T11) a été annulée dans le backlog de travail. La consultation des avis existants reste disponible. La conformité finale à cette exigence initiale reste à confirmer.
- La commande concerne une seule crèmerie à la fois. Il n'y a pas de panier multi-crèmeries ni de paiement en ligne. Le statut « Payée » peut apparaître dans les données existantes, mais ne correspond pas à une transaction de paiement en ligne effectuée par le site.
- Les catégories de saveurs proviennent des produits existants; une crèmerie nouvellement créée sans produit n'apparaît pas lorsqu'un filtre de saveur est actif. Il n'existe pas de gestion des produits dans le formulaire propriétaire.
- Le filtre de proximité, la confirmation du mot de passe et certaines améliorations dynamiques des images ne sont pas intégrés comme fonctionnalités finalisées.
- Certains comptes de démonstration importés peuvent nécessiter un profil client associé (cas observé avec Marie Dubois). Vérifier la cohérence des données avant la démonstration.
- La validation de la longueur du mot de passe côté serveur utilise une longueur en octets; les caractères multioctets peuvent donc donner une différence avec la validation côté navigateur.

### État de validation
Les fonctionnalités principales ont été vérifiées progressivement avec l'utilisateur. Le 17 décembre 2026, la création, la consultation, l'annulation et la suppression des commandes ainsi que l'affichage des boutons ont été confirmés. Le commit `9120f2a` (« Gestion des commandes et harmonisation des boutons ») est synchronisé sur la branche `main` de GitHub; l'utilisateur a également confirmé le fonctionnement du site WebDev après la synchronisation finale des CSS. Une réinstallation complète à partir d'une base vide, un contrôle d'accessibilité exhaustif et une vérification croisée avec un second propriétaire ne sont pas établis comme validés. Ce document n'annonce pas de nouveaux tests indépendants.

Ce projet est réalisé dans un contexte pédagogique. La documentation technique finale détaillera l'installation, la base de données, les choix de conception et les limitations.
