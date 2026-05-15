# Helios E-Commerce Insights

> **Plateforme intelligente de collecte, d'analyse et de visualisation des donnees d'un site e-commerce.**

[![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat&logo=php)]()
[![Python](https://img.shields.io/badge/Python-3.8+-3776AB?style=flat&logo=python)]()
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql)]()
[![License](https://img.shields.io/badge/License-Academic-orange.svg)]()

---

## A propos du projet

**Projet de Fin d'Etudes** - Licence Informatique 2026
**Entreprise d'accueil :** Helios IT (Bizerte, Tunisie)

Helios E-Commerce Insights est une plateforme web de Business Intelligence destinee aux responsables e-commerce. Elle centralise les donnees depuis plusieurs sources, les analyse via du Machine Learning, et facilite la prise de decisions strategiques grace a des dashboards interactifs.

### Fonctionnalites principales

- **Landing page publique** : presentation produit professionnelle
- **Authentification securisee** : BCrypt + sessions + CSRF + anti-brute force
- **Gestion des roles** : Admin / Manager / Viewer (RBAC)
- **Profil utilisateur** : changement de mot de passe + historique des connexions
- **Gestion des utilisateurs (admin)** : CRUD complet + reinitialisation + deblocage
- **Audit de securite** : journalisation de toutes les tentatives de connexion
- **Dashboards interactifs** : 7 pages d'analyse (KPI, ventes, clients, produits, cohortes, segmentation, recommandations)
- **Machine Learning** :
  - Segmentation clientele (RFM + KMeans, 4 clusters)
  - Predictions de campagnes (Linear Regression : meilleur jour/heure)
  - Recommandations produits
- **ETL Python** : collecte multi-sources -> Data Warehouse
- **Visualisations** : Chart.js avec graphiques interactifs

---

## Architecture du projet

```
pfe2026/
+-- index.php                       Point d'entree (redirige vers la landing)
+-- dashboard.php                   Compatibilite (redirige vers overview)
+-- generate_admin.php              Script de creation du compte admin (a supprimer apres usage)
+-- .htaccess                       Config Apache (securite + routing)
+-- .gitignore
+-- README.md                       Documentation complete
+-- INSTALL.md                      Guide d'installation rapide
+-- requirements.txt                Dependances Python
|
+-- auth/                           Authentification
|   +-- login.php                   Page de connexion
|   +-- register.php                Creation utilisateur (admin only)
|   +-- logout.php                  Deconnexion
|   +-- process_login.php           Traitement login + anti-brute force
|   +-- process_register.php        Traitement inscription
|   +-- auth_guard.php              Middleware d'authentification
|
+-- backend/                        API JSON (endpoints AJAX)
|   +-- api_guard.php               Protection 401 des endpoints
|   +-- db.php                      Connexion mysqli centralisee
|   +-- get_kpis.php
|   +-- get_top_products.php
|   +-- get_revenue_products.php
|   +-- get_best_customer.php
|   +-- get_customers.php
|   +-- get_orders.php
|   +-- get_products.php
|   +-- get_customer_segments.php   Segmentation RFM + KMeans
|   +-- get_customer_cohorts.php    Analyse de cohortes
|   +-- get_campaign_recommendations.php Recommandations ML
|   +-- update_password.php         Changement de mot de passe
|   +-- manage_users.php            Actions admin sur les users
|
+-- includes/                       Composants et configuration
|   +-- config.php                  Configuration centralisee (BDD, URLs, securite)
|   +-- session.php                 Gestion des sessions securisees
|   +-- csrf.php                    Protection CSRF
|   +-- header.php                  En-tete commun des pages
|   +-- sidebar.php                 Menu lateral
|   +-- footer.php                  Pied de page commun
|
+-- pages/                          Pages du dashboard
|   +-- home.php                    Landing page publique
|   +-- overview.php                Vue d'ensemble (KPI + insights)
|   +-- segmentation.php            Segmentation clientele ML
|   +-- cohorts.php                 Analyse de cohortes
|   +-- products.php                Top produits
|   +-- revenue.php                 Chiffre d'affaires
|   +-- orders.php                  Commandes
|   +-- recommendations.php         Recommandations ML
|   +-- profile.php                 Mon profil utilisateur
|   +-- users.php                   Gestion des utilisateurs (admin only)
|
+-- assets/
|   +-- css/
|   |   +-- style.css               CSS principal du dashboard
|   |   +-- home.css                CSS de la landing page
|   |   +-- profile.css             CSS profil + gestion users
|   |   +-- fixes.css               Correctifs CSS
|   +-- js/
|       +-- common.js               Utilitaires JS partages
|       +-- overview.js, segmentation.js, cohorts.js, products.js,
|       +-- revenue.js, orders.js, recommendations.js
|       +-- profile.js              Validation client du profil
|       +-- users.js                Recherche en temps reel
|
+-- etl/                            Scripts Python (ETL + ML)
|   +-- config.py                   Configuration centralisee
|   +-- build_central_schema.py     Creation du schema BDD
|   +-- run_real_etl.py             Pipeline ETL principal
|   +-- customer_segmentation.py    Clustering KMeans (RFM)
|   +-- customer_cohorts.py         Analyse de cohortes
|   +-- campaign_recommendations.py Linear Regression
|   +-- run_etl.bat                 Lancement Windows
|
+-- sql/
    +-- auth_tables.sql             Schema d'authentification
```

---

## Installation

### Prerequis

- **Serveur web** : XAMPP, WAMP, ou LAMP (Apache + PHP 8.0+ + MySQL)
- **Python 3.8+** (pour l'ETL)
- **Navigateur moderne** : Chrome, Firefox, Edge

### Etape 1 - Placer le projet

Place le dossier `pfe2026/` dans :
- **XAMPP** : `C:\xampp\htdocs\`
- **WAMP**  : `C:\wamp64\www\`

### Etape 2 - Demarrer les services

Demarre **Apache** et **MySQL** depuis le panneau de controle XAMPP/WAMP.

### Etape 3 - Configurer la connexion BDD

Ouvre `includes/config.php` et adapte si necessaire :

```php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'helios_db');
define('DB_PORT', 3307);   // 3306 pour XAMPP par defaut

define('APP_URL', 'http://localhost:800/pfe2026');   // Adapter selon ton port Apache
```

Egalement dans `etl/config.py` pour les memes credentials.

### Etape 4 - Creer les bases de donnees

Ouvre phpMyAdmin et execute :

```sql
CREATE DATABASE helios_db    CHARACTER SET utf8mb4;
CREATE DATABASE helios_raw   CHARACTER SET utf8mb4;
CREATE DATABASE helios_raw_2 CHARACTER SET utf8mb4;
```

Importe ensuite les dumps PrestaShop dans `helios_raw` et `helios_raw_2`.

### Etape 5 - Construire le schema Data Warehouse

```bash
cd etl
python build_central_schema.py
```

### Etape 6 - Creer les tables d'authentification

Dans phpMyAdmin, base `helios_db`, onglet SQL, copie-colle le contenu de `sql/auth_tables.sql` et execute.

### Etape 7 - Installer les dependances Python

```bash
pip install -r requirements.txt
```

### Etape 8 - Lancer l'ETL

```bash
cd etl
python run_real_etl.py
```

### Etape 9 - Creer le compte admin

Ouvre dans le navigateur :
```
http://localhost:800/pfe2026/generate_admin.php
```

**Identifiants par defaut** :
- Username : `admin`
- Password : `Admin@2026`

**IMPORTANT** : Supprime ensuite le fichier `generate_admin.php` pour des raisons de securite.

### Etape 10 - Acceder a la plateforme

```
http://localhost:800/pfe2026/
```

Tu arrives sur la landing page. Clique sur "Se connecter" pour acceder au dashboard.

---

## Securite

L'application implemente les mesures suivantes :

| Mesure | Description |
|---|---|
| **Hash BCrypt** | Mots de passe hashes avec un cost factor de 10 |
| **Sessions securisees** | HttpOnly, SameSite=Strict, regeneration d'ID |
| **Protection CSRF** | Token unique par session sur tous les formulaires |
| **Requetes preparees** | Anti SQL-injection partout |
| **Anti brute force** | Verrouillage du compte apres 5 echecs (15 min) |
| **Journalisation** | Table `login_logs` pour audit complet |
| **Timeout d'inactivite** | Deconnexion automatique apres 30 min |
| **Validation des redirections** | Anti open-redirect |
| **Headers HTTP** | X-Frame-Options, X-XSS-Protection, etc. |
| **RBAC** | Controle d'acces par roles |
| **Anti-lockout** | Impossible de supprimer/desactiver le dernier admin |
| **Self-protection** | On ne peut pas se modifier soi-meme via la gestion users |

---

## Modules de Machine Learning

### 1. Segmentation RFM + KMeans

- **Features** : Recency, Frequency, Monetary (RFM)
- **Preprocessing** : StandardScaler (normalisation)
- **Algorithme** : KMeans clustering (k=4)
- **Validation** : profils des clusters analyses statistiquement
- **Sortie** : 4 segments (Dormant, Low Value, Mid Value, VIP Inactive)

### 2. Recommandations de campagnes

- **Algorithme** : Linear Regression
- **Features** : jour de la semaine, heure, mois
- **Predictions** :
  - Meilleur jour pour lancer une campagne
  - Meilleure heure de la journee
  - Revenu attendu
  - Top produits a promouvoir

### 3. Analyse de cohortes

- **Approche** : analyse statistique
- **Sortie** : matrice de retention par mois d'acquisition (12 mois glissants)

---

## Stack technique

| Couche | Technologies |
|---|---|
| **Frontend** | PHP 8, HTML5, CSS3, JavaScript ES6 |
| **Visualisations** | Chart.js + chartjs-plugin-datalabels |
| **Backend API** | PHP 8 (mysqli, prepared statements) |
| **ETL / ML** | Python 3.8+, Pandas, NumPy, scikit-learn, PyMySQL |
| **Algorithmes ML** | KMeans clustering, Linear Regression, StandardScaler |
| **Base de donnees** | MySQL 5.7+ / MariaDB |
| **Securite** | BCrypt, Sessions PHP, CSRF tokens |
| **Serveur** | Apache 2.4+ |

---

## Auteurs

- **Habib Souissi** - Etudiant Licence 3 - Developpement complet
- **[Nom du binome]** - Etudiant Licence 3

**Encadrants :**
- M./Mme [Nom] - Encadrant Helios IT
- M./Mme [Nom] - Encadrant academique

---

## Licence

Projet academique - Tous droits reserves.
**Helios E-Commerce Insights** © 2026
