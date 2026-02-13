# Takalo-takalo - Plateforme d'échange d'objets

## À propos

Takalo-takalo est une plateforme web permettant aux utilisateurs d'échanger des objets entre eux (vêtements, livres, DVD, électronique, etc.).

## Fonctionnalités du Frontoffice (implémentées)

### 1. Authentification
- ✅ Inscription avec validation
- ✅ Connexion sécurisée
- ✅ Déconnexion
- ✅ Gestion des sessions utilisateur

### 2. Gestion des objets
- ✅ Créer un nouvel objet avec titre, description, prix estimatif et photos
- ✅ Modifier ses objets
- ✅ Supprimer ses objets
- ✅ Upload multiple de photos
- ✅ Afficher ses objets personnels

### 3. Parcourir les objets
- ✅ Liste de tous les objets disponibles (sauf les siens)
- ✅ Barre de recherche par titre
- ✅ Filtrer par catégorie
- ✅ Fiche détaillée de chaque objet avec photos

### 4. Propositions d'échange
- ✅ Proposer un échange avec l'un de ses objets
- ✅ Voir les propositions reçues
- ✅ Voir les propositions envoyées
- ✅ Accepter une proposition (échange finalisé)
- ✅ Refuser une proposition

### 5. Historique d'appartenance
- ✅ Voir l'historique complet de chaque objet
- ✅ Affiche les anciens propriétaires avec dates/heures d'échange

### 6. Dashboard
- ✅ Vue d'ensemble avec statistiques personnelles
- ✅ Nombre d'objets possédés
- ✅ Nombre de propositions en attente
- ✅ Nombre d'échanges effectués
- ✅ Accès rapide aux fonctionnalités

## Architecture technique

### Stack
- **Framework**: Flight PHP (lightweight MVC framework)
- **Base de données**: MySQL
- **Frontend**: Bootstrap 5 + HTML5
- **Sessions**: PHP native

### Structure du projet

```
flight-app/
├── app/
│   └── controllers/
│       ├── HomeController.php
│       ├── AuthController.php
│       ├── ObjectController.php
│       └── ExchangeController.php
├── config/
│   └── config.php
├── public/
│   ├── index.php (point d'entrée)
│   └── uploads/ (dossier pour les photos)
├── views/
│   ├── layout.php (template principal)
│   ├── home/
│   │   ├── index.php
│   │   └── dashboard.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── objects/
│   │   ├── my_objects.php
│   │   ├── add_object.php
│   │   ├── edit_object.php
│   │   ├── list_objects.php
│   │   └── object_detail.php
│   ├── exchanges/
│   │   └── my_exchanges.php
│   └── 404.php
├── composer.json
└── storage/
    └── logs/
```

### Base de données

**Tables principales:**
- `users` - Utilisateurs enregistrés
- `categories` - Catégories d'objets
- `objects` - Objets mis en ligne
- `object_photos` - Photos des objets
- `exchange_proposals` - Propositions d'échange
- `exchange_history` - Historique des échanges effectués

## Installation

### Prérequis
- PHP 7.4+
- MySQL 5.7+
- Composer

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <votre-repo-git>
   cd flight-app
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Créer la base de données**
   ```bash
   mysql -u root -p < ../base/base.sql
   ```

4. **Configurer la base de données**
   - Ouvrir `config/config.php`
   - Modifier les paramètres MySQL si nécessaire:
     - `host`: localhost
     - `dbname`: exchange
     - `username`: root
     - `password`: (votre mot de passe MySQL)

5. **Créer le dossier uploads**
   ```bash
   mkdir -p public/uploads
   chmod 755 public/uploads
   ```

6. **Démarrer le serveur**
   ```bash
   php -S localhost:8000 -t public/
   ```

7. **Accéder à l'application**
   - Ouvrir http://localhost:8000 dans une navigateur

## Données de test

La base de données est pré-remplie avec:
- **Utilisateurs**: alice, bob, charlie, diana (mot de passe: password123)
- **Catégories**: Vêtements, Livres, DVD/Films, Électronique, Sports, Meubles, Jeux, Autre
- **Objets exemples**: Plusieurs objets pour chaque utilisateur

**Identifiants de connexion par défaut:**
- Email: `alice@example.com`
- Mot de passe: `password123`

## Routes principales

### Authentification
- `GET /login` - Page de connexion
- `POST /login` - Traiter la connexion
- `GET /register` - Page d'inscription
- `POST /register` - Traiter l'inscription
- `GET /logout` - Déconnexion

### Objets
- `GET /my-objects` - Mes objets
- `GET /add-object` - Formulaire d'ajout
- `POST /add-object` - Créer un objet
- `GET /edit-object/:id` - Formulaire de modification
- `POST /update-object/:id` - Mettre à jour
- `GET /delete-object/:id` - Supprimer
- `GET /objects` - Lister tous les objets (avec recherche/filtres)
- `GET /object-detail/:id` - Détails + historique + proposer un échange

### Échanges
- `GET /exchanges` - Gérer mes échanges
- `POST /propose-exchange/:id` - Proposer un échange
- `GET /accept-proposal/:id` - Accepter une proposition
- `GET /reject-proposal/:id` - Refuser une proposition

### Autre
- `GET /` - Page d'accueil
- `GET /dashboard` - Dashboard utilisateur

## Sécurité

### Mesures implémentées
- ✅ Hash SHA256 pour les mots de passe
- ✅ Vérification des sessions utilisateur
- ✅ Protection contre l'accès à des ressources d'autres utilisateurs
- ✅ Validation des entrées utilisateur
- ✅ Échappement HTML avec htmlspecialchars()
- ✅ Validation des types MIME pour les uploads

### À améliorer (hors scope frontoffice)
- [ ] Implémenter JWT pour les APIs
- [ ] CSRF tokens
- [ ] Rate limiting
- [ ] Validation côté serveur plus complète

## Contrôle de version

- **Repository**: [Lien Git public à fournir]
- **Branches**: main
- **Commits**: Réguliers et descriptifs

## Équipe de développement

**Nom et numéro ETU:**
- À remplir dans le footer du layout.php

## Améliorations futures (Partie 2)

- [ ] Statistiques dans le backoffice
- [ ] Système de notation/avis
- [ ] Notifications en temps réel
- [ ] Messagerie privée entre utilisateurs
- [ ] Recherche avancée
- [ ] Favoris/Wish-list

## Support & Documentation

Pour toute question, consultez:
- Flight PHP: https://flightphp.com
- Bootstrap 5: https://getbootstrap.com
- MySQ DOCS: https://dev.mysql.com

---

**Développé avec ❤️ - Takalo-takalo 2026**
=======
# R-vision-Fevrier

