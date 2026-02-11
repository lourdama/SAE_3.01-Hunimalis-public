# HUNIMALIS | PLATEFORME DE SERVICES ANIMALIERS

![Version](https://img.shields.io/badge/Version-1.0.0--RC-blue?style=flat-square)
![Build](https://img.shields.io/badge/Build-Passing-success?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square)
![Framework](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square)
![Database](https://img.shields.io/badge/PostgreSQL-17-336791?style=flat-square)

## 📌 PRÉSENTATION DU PROJET (SAE 3.01)

**Hunimalis** est une solution web SaaS centralisée dédiée à l'écosystème animalier. Elle connecte les propriétaires d'animaux avec des professionnels certifiés (Vétérinaires, Toiletteurs, Pensions, Comportementalistes) via une interface moderne et intuitive.

Ce projet académique (IUT Annecy - Département Informatique) démontre la maîtrise d'une architecture MVC complexe, l'intégration d'APIs tierces et le déploiement sur une infrastructure Linux.

---

## 🚀 FONCTIONNALITÉS CLÉS

### 👥 Espace Client (Propriétaires)
* **Recherche Géolocalisée :** Moteur de recherche avancé (OpenStreetMap) pour trouver des pros à proximité.
* **Prise de Rendez-vous :** Agenda en temps réel avec gestion des conflits.
* **Boutique en Ligne :** Catalogue produits, panier d'achat (`PanierController`) et paiement sécurisé (Stripe).
* **Carnet de Santé :** Suivi numérique des animaux de compagnie.

### 🏢 Espace Professionnel (SaaS)
* **Gestion RH :** Administration des employés, des horaires et des plannings (`EmployeController`, `PlanningEtablissement`).
* **Gestion Commerciale :** Facturation, suivi des commandes et gestion des stocks.
* **Outils Métier :** Rappels SMS automatiques (Vonage), fiches de soins personnalisées.

### 🛡️ Administration & Sécurité
* **Rôles & Permissions :** Système polymorphique (Client / Pro / Admin / Secrétaire).
* **Validation KYC :** Workflow de vérification des sociétés.
* **Sécurité Renforcée :** Headers HTTP stricts, CSRF protection, CSP.
* **Monitoring :** Laravel Pulse pour le suivi des performances serveur.

---

## 🛠️ STACK TECHNIQUE

### Backend
* **Framework :** Laravel 10.x
* **Langage :** PHP 8.1+
* **Base de Données :** PostgreSQL 17 (Types avancés, Contraintes strictes)
* **Services Tiers :** Stripe (Paiement), Vonage (SMS), OpenStreetMap (Carto)

### Frontend
* **Moteur de Template :** Blade
* **Styles :** Tailwind CSS v3.4 & FontAwesome
* **JavaScript :** Alpine.js, Vanilla JS, Vite
* **Maps :** Leaflet / OpenStreetMap

---

## ⚙️ GUIDE D'INSTALLATION DÉTAILLÉ

### 1. Cloner le Projet
Récupérez la branche correspondant à votre environnement de développement :
```bash
# Remplacer 'votrePrenomEnMinuscule' par votre branche
git clone -b votreprenomenminuscule https://github.com/lourdama/SAE_3.01-Hunimalis.git
cd SAE_3.01-Hunimalis

# Configurer l'identité Git locale
git config --local user.email "prenom.nom@etu.univ-smb.fr"
git config --local user.name "prenom"
```

### 2. Configuration de l'Environnement
```bash
# Copier le fichier d'exemple
cp .env.example .env

# Installer les dépendances PHP & JS
composer install
npm install

# Générer la clé de chiffrement
php artisan key:generate

# Créer le lien symbolique pour le stockage public
# Note : Supprimer l'ancien lien si erreur
rm -R public/storage
php artisan storage:link
```

### 3. Base de Données & Migrations (PostgreSQL)
Assurez-vous que votre base PostgreSQL est configurée dans `.env`.
```bash
# Exécuter les migrations
php artisan migrate

# Astuces SQL (PgAdmin) :
# - Search path : SET search_path TO dev;
# - Reset Table : TRUNCATE TABLE [nomTable] RESTART IDENTITY CASCADE;
```

### 4. Lancement
```bash
# 1. Compiler les assets (dans un terminal)
npm run build

# 2. Lancer le serveur PHP (dans un autre terminal)
php -S 0.0.0.0:3311 -t public
```

---

## 🔧 COMMANDES UTILES & DÉPANNAGE

### Gestion du Cache
Commandes essentielles en cas de modification de configuration ou de routes :
```bash
# Nettoyage complet (Config, Routes, Cache, Vues)
php artisan optimize:clear

# Recharger les routes uniquement
php artisan route:clear
php artisan route:cache

# Mettre en cache pour la production
php artisan optimize
```

### Monitoring (Laravel Pulse)
Pour surveiller l'état du serveur en temps réel :
```bash
# Lancer le check et le worker en arrière-plan
nohup php artisan pulse:check > storage/logs/pulse-check.log 2>&1 &
nohup php artisan pulse:work > storage/logs/pulse-work.log 2>&1 &
```

### Authentification Google
Si vous configurez Socialite, utilisez l'ID Client suivant dans votre `.env` :
`GOOGLE_CLIENT_ID=125681265745-o2ku7t9ib45jr76lojs0kct55004rlqe.apps.googleusercontent.com`

---

## 📂 STRUCTURE DU PROJET

L'architecture respecte les standards Laravel avec une nomenclature stricte :

* **`app/Models/`** : `Produit`, `Commande`, `RendezVous` (Relations Eloquent).
* **`app/Http/Controllers/`** : `PanierController`, `PlanningController`, `ProSecurityController`.
* **`resources/views/`** : Organisation par contexte (`boutique`, `planning`, `pro`).

---

## 📜 LICENCE & CRÉDITS

Projet réalisé dans le cadre de la SAE 3.01 à l'IUT d'Annecy (Université Savoie Mont Blanc).
**Auteurs :** Équipe de développement Hunimalis.
