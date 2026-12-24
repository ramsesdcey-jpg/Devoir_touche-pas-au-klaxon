# Touche pas au klaxon 🚗

## Présentation

**Touche pas au klaxon** est une application web de covoiturage interne à une entreprise, développée dans le cadre de la formation **Développeur Web et Web Mobile (DWWM)**.

L'application permet aux employés de consulter les trajets disponibles entre les différentes agences de l'entreprise, de proposer leurs propres trajets et de consulter les coordonnées des conducteurs après authentification.

Elle comprend également un espace d'administration pour la consultation des employés et la gestion des agences et des trajets.

Le projet repose sur une architecture **MVC (Modèle-Vue-Contrôleur)** développée en PHP.

## Fonctionnalités

### Visiteur non connecté

- Consulter les trajets futurs disposant de places disponibles.
- Visualiser les agences de départ et d'arrivée, les dates, les heures et les places restantes.
- Accéder au formulaire de connexion.
- Les coordonnées des conducteurs restent réservées aux utilisateurs authentifiés.

### Employé connecté

- Se connecter et se déconnecter.
- Consulter les détails des trajets et les coordonnées des conducteurs.
- Proposer un trajet entre deux agences différentes.
- Définir les dates, les heures et le nombre de places.
- Modifier ou supprimer ses propres trajets.
- Consulter les messages de confirmation et les erreurs de validation.

### Administrateur

- Accéder à un tableau de bord dédié.
- Consulter la liste des employés.
- Consulter, créer, modifier et supprimer des agences.
- Consulter tous les trajets, y compris les trajets complets ou passés.
- Modifier ou supprimer les trajets de l'application.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.2 | Développement côté serveur |
| MySQL / MariaDB | Base de données relationnelle |
| PDO | Accès sécurisé à la base de données |
| Bramus Router | Gestion des routes HTTP |
| Composer | Gestion des dépendances PHP et autoloading PSR-4 |
| Bootstrap 5 | Composants et mise en page responsive |
| Sass | Personnalisation des styles et des couleurs |
| Node.js / npm | Gestion des dépendances front-end et compilation Sass |
| PHPUnit 11 | Tests automatisés |
| PHPStan | Analyse statique du code PHP |
| Git / GitHub | Versionnement du projet |

## Architecture du projet

Le projet suit une architecture MVC :

- **Models** : accès aux données et opérations SQL.
- **Views** : affichage des pages et formulaires.
- **Controllers** : traitement des requêtes, validations et autorisations.

Structure principale :

```text
app/
├── Controllers/
│   ├── AdminController.php
│   ├── AgencyManageController.php
│   ├── AuthController.php
│   ├── TripController.php
│   ├── TripCreateController.php
│   └── TripManageController.php
├── Core/
│   ├── Database.php
│   └── Security.php
├── Models/
│   ├── Agency.php
│   ├── Trip.php
│   └── User.php
└── Views/
    ├── admin/
    ├── auth/
    ├── partials/
    └── trips/

config/
database/
├── schema.sql
└── seed.sql
public/
├── assets/css/main.css
├── index.php
└── router.php
resources/
└── scss/main.scss
tests/
├── Unit/
└── Integration/
    ├── AgencyTest.php
    └── TripTest.php

composer.json
package.json
phpunit.xml
phpstan.neon
README.md
```

Les dossiers `vendor/` et `node_modules/` sont générés lors de l'installation des dépendances.

## Prérequis

Pour exécuter le projet localement :

- PHP 8.2 ou version compatible.
- MySQL ou MariaDB.
- Composer.
- Node.js et npm, pour compiler les fichiers Sass.
- Un serveur local tel que XAMPP.
- Git, pour récupérer le dépôt.

Les extensions PHP nécessaires incluent notamment `pdo_mysql`, `mbstring`, `dom`, `xml`, `xmlwriter` et `zip`.

## Installation

### 1. Récupérer le projet

Cloner le dépôt GitHub :

```bash
git clone URL_DU_DEPOT_GITHUB
```

Ouvrir ensuite le dossier du projet dans VS Code ou dans un terminal.

### 2. Installer les dépendances PHP

À la racine du projet :

```bash
composer install
```

Cette commande installe les dépendances déclarées dans `composer.lock`, notamment le routeur et les outils de développement.

### 3. Installer les dépendances front-end

```bash
npm ci
```

Compiler Sass et Bootstrap :

```bash
npm run css:build
```

Le fichier CSS généré est disponible dans :

`public/assets/css/main.css`

### 4. Préparer la base de données

Démarrer MySQL depuis XAMPP.

Dans phpMyAdmin, importer les fichiers SQL dans cet ordre :

1. `database/schema.sql` : création de la base `touche_pas_au_klaxon` et de ses tables.
2. `database/seed.sql` : insertion des données de démonstration.

Le jeu de données contient :

- 12 agences.
- 20 utilisateurs.
- 5 trajets fictifs.

**Important :** ces scripts sont conçus pour une première installation sur une base vide. Le jeu de données ne doit pas être réimporté plusieurs fois.

Les dates des trajets sont calculées relativement au moment de l'importation afin de disposer de trajets futurs, complets et passés.

### 5. Configurer la connexion MySQL

Dans le dossier `config/`, copier :

`database.example.php`

vers :

`database.php`

Adapter les paramètres à l'environnement local :

- Hôte MySQL.
- Port.
- Nom de la base : `touche_pas_au_klaxon`.
- Identifiant MySQL.
- Mot de passe MySQL.

Le fichier `config/database.php` est local et ne doit pas être publié sur GitHub.

### 6. Démarrer l'application

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public public/router.php
```

Ouvrir ensuite :

`http://localhost:8000`

La page d'accueil permet de consulter les trajets disponibles.

## Comptes de démonstration

Deux comptes permettent de tester les principaux rôles de l'application.

| Rôle | Adresse email | Mot de passe |
|---|---|---|
| Administrateur | alexandre.martin@email.fr | AdminDemo2026! |
| Employée | sophie.dubois@email.fr | EmployeDemo2026! |

Ces comptes sont exclusivement destinés à la démonstration locale. Les mots de passe de démonstration ne doivent pas être réutilisés dans un environnement réel.

## Tests automatisés

### PHPUnit

Les tests d'intégration sont situés dans :

`tests/Integration/`

Ils vérifient les opérations d'écriture sur les agences et les trajets, ainsi que certaines restrictions d'autorisation au niveau des modèles.

Pour lancer tous les tests :

```bash
vendor/bin/phpunit
```

Sur Windows :

```powershell
.\vendor\bin\phpunit.bat
```

**Résultat de validation : 11 tests réussis.**

Les tests d'intégration utilisent une base dédiée :

`covoiturage_test`

Elle dispose de son propre compte MySQL, dont les droits sont limités à cette base.

La configuration correspondante se trouve dans `config/database.test.php`. Ce fichier contient des paramètres locaux et ne doit pas être versionné.

Ne jamais exécuter les tests d'intégration avec les identifiants de la base principale.

### PHPStan

La configuration de l'analyse statique se trouve dans :

`phpstan.neon`

Pour exécuter l'analyse :

```bash
vendor/bin/phpstan analyse --configuration=phpstan.neon --no-progress
```

Sur Windows :

```powershell
.\vendor\bin\phpstan.bat analyse --configuration=phpstan.neon --no-progress
```

**Résultat de validation : aucune erreur au niveau 5.**

## Sécurité et validation

L'application intègre plusieurs mesures de protection :

- Utilisation de requêtes préparées avec PDO.
- Mots de passe stockés sous forme de hash.
- Protection CSRF des formulaires.
- Validation des données côté serveur.
- Échappement des données affichées dans les vues HTML.
- Vérification de l'authentification.
- Contrôle des permissions selon le rôle et la propriété des trajets.
- Contraintes d'intégrité et clés étrangères dans MySQL.
- Séparation entre base principale et base de tests.

Ces mécanismes contribuent à sécuriser les opérations de l'application sans constituer un audit de sécurité exhaustif.

## Modélisation de la base de données

La base comprend trois entités principales :

- `utilisateurs` : informations des employés et rôles.
- `agences` : agences de l'entreprise.
- `trajets` : trajets proposés par les employés.

Chaque trajet possède un conducteur, une agence de départ et une agence d'arrivée.

Le schéma SQL est disponible dans `database/schema.sql`.

Les représentations MCD et MLD seront jointes au dossier de livraison dans `docs/`.

## État du projet

L'application est fonctionnelle et les principales fonctionnalités ont été vérifiées manuellement.

Les tests d'intégration PHPUnit sont réussis et l'analyse PHPStan ne signale aucune erreur au niveau 5.

La documentation et les éléments de modélisation sont en cours de finalisation.

## Contexte

Projet pédagogique réalisé dans le cadre de la formation **Développeur Web et Web Mobile**.