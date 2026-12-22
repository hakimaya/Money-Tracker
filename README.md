# Money Tracker 2.0

Application web de gestion des finances personnelles développée dans le cadre de la formation YouCode – UM6P.

**Statut : En cours de développement**

## Présentation

Money Tracker est une application web permettant aux utilisateurs de gérer leurs revenus et leurs dépenses, d'organiser leurs transactions par catégorie et de suivre leur situation financière depuis un espace personnel sécurisé.

Cette deuxième version représente une évolution du projet initial basé sur SQL vers une application web dynamique utilisant PHP et MySQL.

## Objectifs

- Développer une application web dynamique.
- Mettre en place un système d'authentification.
- Manipuler une base de données MySQL avec PHP et PDO.
- Implémenter les opérations CRUD.
- Sécuriser les données personnelles des utilisateurs.
- Présenter des statistiques financières.

## Fonctionnalités

### Authentification

- [ ] Création d'un compte
- [ ] Connexion
- [ ] Déconnexion
- [ ] Gestion des sessions

### Gestion des revenus

- [ ] Consulter les revenus
- [ ] Ajouter un revenu
- [ ] Modifier un revenu
- [ ] Supprimer un revenu

### Gestion des dépenses

- [ ] Consulter les dépenses
- [ ] Ajouter une dépense
- [ ] Modifier une dépense
- [ ] Supprimer une dépense

### Gestion des catégories

- [ ] Consulter les catégories
- [ ] Ajouter une catégorie
- [ ] Modifier une catégorie
- [ ] Supprimer une catégorie

### Tableau de bord

- [ ] Total des revenus
- [ ] Total des dépenses
- [ ] Calcul du solde disponible
- [ ] Statistiques du mois en cours

### Recherche, filtrage et tri

- [ ] Recherche des transactions
- [ ] Filtrage par catégorie
- [ ] Filtrage par période
- [ ] Tri par montant
- [ ] Tri par date

## Technologies utilisées

| Technologie | Utilisation |
|-------------|-------------|
| HTML5 | Structure des pages |
| CSS3 | Interface utilisateur |
| PHP | Logique côté serveur |
| MySQL | Gestion de la base de données |
| SQL | Manipulation des données |
| PDO | Communication entre PHP et MySQL |
| Docker | Environnement de base de données |
| Git | Gestion des versions |
| GitHub | Hébergement du code source |
| Jira | Planification du projet |
| Draw.io | Conception des diagrammes |

## Conception

La conception du projet repose sur deux diagrammes :

- Use Case Diagram
- Entity Relationship Diagram (ERD)

### Base de données

Le modèle de données repose sur trois tables principales :

| Table | Description |
|-------|-------------|
| users | Gestion des utilisateurs |
| categories | Gestion des catégories personnelles |
| transactions | Gestion des revenus et des dépenses |

### Relations

- Un utilisateur peut posséder plusieurs catégories.
- Un utilisateur peut effectuer plusieurs transactions.
- Une catégorie peut être associée à plusieurs transactions.
- Chaque transaction appartient à un utilisateur et à une catégorie.

## Structure du projet

Structure principale actuelle :

```text
Money-Tracker/
│
├── config/
│   ├── database.php
│   └── credentials.php
│
├── database.sql
├── .gitignore
└── README.md
```

La structure sera complétée au fur et à mesure du développement.

## Installation et configuration

### Prérequis

- PHP
- Extensions PDO et pdo_mysql
- MySQL
- Docker
- Git

### Configuration de la base de données

1. Cloner le repository.
2. Démarrer le serveur MySQL.
3. Créer la base de données money_tracker.
4. Importer le fichier database.sql dans une base de développement vide après finalisation du schéma.
5. Créer le fichier config/credentials.php.
6. Configurer les identifiants MySQL.

```php
<?php

$username = 'YOUR_USERNAME';
$password = 'YOUR_PASSWORD';
```

Le fichier credentials.php est ignoré par Git afin de protéger les identifiants de connexion.

### Configuration PDO

La connexion entre PHP et MySQL est configurée dans le fichier config/database.php.

Configuration actuelle :

- Host : 127.0.0.1
- Port : 3306
- Database : money_tracker
- Charset : utf8mb4

### Test de connexion

```bash
php config/database.php
```

Le test de connexion reste à valider.

## Sécurité

### Mesures mises en place

- Séparation des identifiants MySQL.
- Protection des identifiants avec .gitignore.
- Gestion des exceptions PDO avec try/catch.

### Mesures prévues

- Utilisation des requêtes préparées PDO.
- Hachage des mots de passe avec password_hash().
- Vérification des mots de passe avec password_verify().
- Protection contre les injections SQL.
- Protection contre les attaques XSS.
- Protection contre les attaques CSRF.
- Validation des données côté serveur.
- Gestion sécurisée des sessions.
- Contrôle des droits d'accès aux données.

## Planification

| Date | Tâches |
|------|--------|
| 21/12/2026 | Conception UML et ERD |
| 22/12/2026 | Authentification et gestion des utilisateurs |
| 23/12/2026 | CRUD des revenus et des dépenses |
| 24/12/2026 | Gestion des catégories et tableau de bord |
| 25/12/2026 | Recherche, filtrage, tri et finalisation |

## État d'avancement

- [x] Analyse du brief
- [x] Diagramme de cas d'utilisation
- [x] Diagramme ERD
- [x] Configuration initiale de PDO
- [x] Protection des identifiants MySQL
- [x] Gestion des exceptions PDO
- [ ] Test de connexion
- [ ] Finalisation de la base de données
- [ ] Authentification
- [ ] Gestion des revenus
- [ ] Gestion des dépenses
- [ ] Gestion des catégories
- [ ] Tableau de bord
- [ ] Recherche, filtrage et tri
- [ ] Tests et validation finale

## Fonctionnalités bonus

- [ ] Gestion des cartes bancaires
- [ ] Exportation PDF
- [ ] Exportation CSV
- [ ] Graphiques statistiques
- [ ] Authentification par OTP
- [ ] Historique des transferts

## Versions

| Version | Description |
|---------|-------------|
| V1.0 | Conception et manipulation de la base de données avec SQL |
| V2.0 | Application web dynamique avec PHP et MySQL |

## Contexte pédagogique

Projet réalisé dans le cadre de la formation Full-Stack Development à YouCode – UM6P.

Année de formation : 2026 – 2027.