# **Kindness App — Projet Symfony**

Ce projet est une application Symfony comprenant :

* Inscription et connexion utilisateur (authentification par formulaire)
* Gestion des rôles (interface admin réservée à ROLE_ADMIN)
* Création automatique de la base de données MySQL au lancement
* Système de challenges (participation, consultation, commentaires, validation admin)
* Espace utilisateur (profil, historique, simulation de don)
* Protections avancées : mot de passe hashé, CSRF, prévention SQL injection, protection XSS

---

# 🔧 **Fonctionnalités développées**

## ✔ **Système Utilisateur**

Dans `src/Entity/User.php` :

* Implémentation de `UserInterface` et `PasswordAuthenticatedUserInterface`
* Colonne JSON `roles` (ROLE_USER par défaut)
* Propriété `plainPassword` pour l’inscription
* Identifiant unique (UUID)
* Date de création enregistrée automatiquement

---

## ✔ **Authentification & Sécurité (security.yaml)**

* Provider basé sur l’entité `User`
* Authentification via `form_login`
* CSRF activé pour le login
* Règles d’accès :

  * `/admin` → réservé à ROLE_ADMIN
  * le reste du site → nécessite d’être connecté
* Déconnexion activée

---

## ✔ **Inscription & Connexion**

### Inscription

* Formulaire `RegistrationFormType`
* Validation : `NotBlank`, `Email`, mot de passe min.
* Hashage du mot de passe
* Rôle utilisateur défini automatiquement
* Sauvegarde via Doctrine ORM

### Connexion

* `SecurityController`
* Page personnalisée avec gestion des erreurs + CSRF token

---

## ✔ **Templates**

* `base.html.twig` affiche dynamiquement :

  * Login / Register si utilisateur déconnecté
  * Logout + lien Admin si ROLE_ADMIN

---

# ⭐ **Fonctionnalités applicatives (Challenges, Commentaires, Dons)**

En plus de la partie utilisateur et sécurité, l'application inclut un module complet de challenges solidaires.

## ✔ **Consulter les challenges**

L'utilisateur peut :

* consulter la liste complète des challenges disponibles
* voir les détails d’un challenge : description, objectifs, statut
* voir les participants et les commentaires associés

## ✔ **Participer à un challenge**

* L’utilisateur connecté peut rejoindre un challenge
* La participation est enregistrée en base (entité Participation)
* Un challenge affiche ses participants et statistiques associées

## ✔ **Commenter un challenge**

* Un utilisateur peut laisser un commentaire sur un challenge
* Le commentaire est lié à l’utilisateur et au challenge
* Les commentaires récents apparaissent sur la page du challenge

## ✔ **Validation administrative**

Les administrateurs disposent d’outils de modération :

* Approver un challenge créé par un utilisateur
* Approver ou refuser un commentaire
* Accéder à une interface dédiée dans `/admin`

## ✔ **Profil utilisateur**

Chaque utilisateur peut consulter son espace personnel :

* Informations de base (email, date de création…)
* Liste des challenges auxquels il a participé
* Activité récente (commentaires, interactions…)

## ✔ **Simuler un don**

Pour sensibiliser à l’impact solidaire, l’utilisateur peut :

* effectuer une simulation de don depuis son espace profil
* sélectionner un montant
* visualiser ce que son don “permettrait de financer”

(Il s’agit d’une simulation : aucun vrai paiement n’est effectué.)

---

# 🔐 **Sécurité**

Toutes les protections standard Symfony sont en place :

### ✔ Hashage des mots de passe

`UserPasswordHasherInterface`

### ✔ CSRF

Formulaires Symfony + login protégé

### ✔ SQL Injection

Doctrine ORM → aucune requête SQL manuelle

### ✔ XSS

Twig auto-escape activé

---

# 🗄️ **Création automatique de la base MySQL**

Pour éviter toute configuration manuelle, une commande Symfony crée automatiquement :

* la base de données (si absente)
* toutes les tables via les migrations

---

## 📌 1. Configuration du `.env`

```
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=kindness
DATABASE_URL="mysql://${DB_USER}:${DB_PASS}@${DB_HOST}:3306/${DB_NAME}"
```

À modifier : DB_HOST, DB_USER, DB_PASS.

---

## 📌 2. Créer la base + migrations

```bash
php bin/console app:setup
```

---

# ▶️ **Lancer le projet**

### 1. Installer les dépendances

```bash
composer install
```

### 2. Configurer la base

Éditer `DB_HOST`, `DB_USER`, `DB_PASS` dans `.env`.

### 3. Exécuter le setup auto

```bash
php bin/console app:setup
```

### 4. Démarrer le serveur

```bash
symfony server:start
```

### 5. Accéder à l'application

* Inscription : [http://localhost:8000/register](http://localhost:8000/register)
* Connexion : [http://localhost:8000/login](http://localhost:8000/login)
* Admin : [http://localhost:8000/admin](http://localhost:8000/admin)

---

# 📝 Notes & choix techniques

* Les formulaires et contrôleurs ont été écrits manuellement
* Doctrine gère la sécurité contre l’injection SQL
* Twig protège automatiquement contre le XSS
* Symfony Forms protègent contre le CSRF
