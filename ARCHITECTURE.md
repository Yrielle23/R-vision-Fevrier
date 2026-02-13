# 🏗️ Architecture de Takalo-takalo

## Vue d'ensemble du flux

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                     UTILISATEUR                            │
│                   (Navigateur web)                         │
│                                                             │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
                    HTTP REQUEST
                           │
        ┌──────────────────┴──────────────────┐
        │                                     │
        ▼                                     ▼
   /public/index.php              Bootstrap 5 CSS/JS
   (Point d'entrée)               (CDN)
        │
        ▼
   ├─ Session Start
   ├─ Charge config.php
   ├─ Connexion BD
   ├─ Charge les contrôleurs
   │
   ▼
   Flight Router
   (Matching de la route)
   │
   ├─ GET /login        → AuthController::loginPage()
   ├─ POST /login       → AuthController::login()
   ├─ GET /objects      → ObjectController::listObjects()
   ├─ POST /propose-... → ExchangeController::proposeExchange()
   └─ ...
   │
   ▼
   Contrôleur PHP
   ├─ Vérifie les permissions (session, propriété)
   ├─ Valide les entrées
   ├─ Interagit avec la BD
   ├─ Appelle la vue
   │
   ▼
   Base de données MySQL
   ├─ Lecture (SELECT)
   ├─ Création (INSERT)
   ├─ Modification (UPDATE)
   └─ Suppression (DELETE)
   │
   ▼
   Vue/(template)
   (Affiche HTML + Bootstrap)
   │
   ▼
   HTTP RESPONSE (HTML)
```

## Fichiers et leurs rôles

### 1. Point d'entrée
**`flight-app/public/index.php`**
- Démarre la session PHP
- Charge Composer autoload
- Configure Flight PHP
- Connecte à la base de données
- Charge les contrôleurs
- Définit toutes les routes
- Lance l'application

### 2. Configuration
**`flight-app/config/config.php`**
- Paramètres de connexion MySQL
- Configuration de l'app
- Restrictions des uploads

### 3. Contrôleurs (Logique métier)

#### `app/controllers/HomeController.php`
- `index()` - Page d'accueil publique
- `dashboard()` - Dashboard de l'utilisateur connecté

#### `app/controllers/AuthController.php`
- `loginPage()` - Affiche le formulaire de connexion
- `login()` - Traite la connexion
- `registerPage()` - Affiche le formulaire d'inscription
- `register()` - Crée un nouvel utilisateur
- `logout()` - Déconnecte l'utilisateur

#### `app/controllers/ObjectController.php`
- `myObjects()` - Liste mes objets
- `addObjectPage()` - Formulaire d'ajout
- `addObject()` - Crée un objet
- `editObjectPage()` - Formulaire de modification
- `updateObject()` - Met à jour un objet
- `deleteObject()` - Supprime un objet
- `listObjects()` - Liste tous les objets (avec recherche/filtre)
- `objectDetail()` - Affiche les détails + historique
- `uploadPhotos()` - Gère les uploads de fichiers

#### `app/controllers/ExchangeController.php`
- `proposeExchange()` - Crée une proposition
- `myExchanges()` - Liste les propositions
- `acceptProposal()` - Accepte et finalise un échange
- `rejectProposal()` - Refuse une proposition

### 4. Vues/ (Présentation - Bootstrap 5)

#### `views/layout.php`
- Template principal de l'application
- Barre de navigation
- Gestion des messages (succès/erreur)
- Footer avec crédits

#### `views/home/`
- `index.php` - Page d'accueil publique
- `dashboard.php` - Dashboard utilisateur

#### `views/auth/`
- `login.php` - Formulaire de connexion
- `register.php` - Formulaire d'inscription

#### `views/objects/`
- `my_objects.php` - Liste mes objets (CRUD)
- `add_object.php` - Formulaire d'ajout
- `edit_object.php` - Formulaire de modification
- `list_objects.php` - Parcourir les objets (avec recherche)
- `object_detail.php` - Détails + historique + échange

#### `views/exchanges/`
- `my_exchanges.php` - Gestion des échanges

#### `views/404.php`
- Page d'erreur 404

### 5. Base de données

#### `base/base.sql`
Crée et configure:
- `users` - Utilisateurs du système
- `categories` - Catégories d'objets
- `objects` - Objets en ligne
- `object_photos` - Photos des objets
- `exchange_proposals` - Propositions d'échange
- `exchange_history` - Historique des échanges

## Flux des données - Exemple: Ajouter un objet

```
┌─────────────────────────────────────────┐
│ Utilisateur clique "Ajouter un objet"   │
└──────────────┬──────────────────────────┘
               │
               ▼
    GET /add-object
               │
               ▼
    ┌─────────────────────────────┐
    │ PHP Router (Flight)         │
    │ Mappe vers                  │
    │ ObjectController::          │
    │ addObjectPage()             │
    └──────────┬──────────────────┘
               │
               ▼
    ┌─────────────────────────────┐
    │ addObjectPage()             │
    │                             │
    │ - Vérifie session           │
    │ - SELECT categories         │
    │ - render() la vue           │
    └──────────┬──────────────────┘
               │
               ▼
    Formulaire affiché (add_object.php)
               │
        Utilisateur remplit
        et envoie
               │
               ▼
    POST /add-object
               │
               ▼
    ┌─────────────────────────────┐
    │ addObject()                 │
    │                             │
    │ - Récupère données POST     │
    │ - Valide les données        │
    │ - INSERT dans objects       │
    │ - uploadPhotos()            │
    │ - redirect avec succès      │
    └──────────┬──────────────────┘
               │
               ▼
    /my-objects (nouvellement créé!)
```

## Flux des données - Exemple: Proposer un échange

```
┌─────────────────────────────────────────┐
│ Utilisateur voit un objet intéressant   │
└──────────┬──────────────────────────────┘
           │
           ▼
GET /object-detail/5
(objet_id = 5)
           │
           ▼
┌──────────────────────────────────────┐
│ ObjectController::objectDetail(5)    │
│                                      │
│ - SELECT object_id = 5               │
│ - SELECT historique d'échange        │
│ - SELECT mes objets (pour proposer)  │
│ - render() la vue                    │
└──────────┬──────────────────────────┘
           │
           ▼
Affichage objet avec formulaire
"Proposer un échange"
           │
Utilisateur sélectionne son objet
et soumet
           │
           ▼
POST /propose-exchange/5
(proposed_object_id = 2)
           │
           ▼
┌────────────────────────────────────────┐
│ ExchangeController::proposeExchange(5) │
│                                        │
│ - Récupère proposed_object_id = 2    │
│ - Vérifie que l'objet 2 m'appartient  │
│ - INSERT dans exchange_proposals :    │
│   object_id = 5                       │
│   proposed_object_id = 2              │
│   status = 'pending'                  │
│ - redirect avec succès                │
└────────────────────────────────────────┘
           │
           ▼
Proposition créée!
(En attente chez le propriétaire de 5)
```

## Flux des données - Exemple: Accepter un échange

```
┌─────────────────────────────────────────┐
│ Propriétaire voit proposition reçue     │
└──────────┬──────────────────────────────┘
           │
           ▼
GET /exchanges
           │
           ▼
┌──────────────────────────────────┐
│ ExchangeController::myExchanges()│
│                                  │
│ - SELECT propositions reçues     │
│ - SELECT propositions envoyées   │
│ - render() la vue                │
└──────────┬───────────────────────┘
           │
           ▼
Affichage des propositions
avec boutons Accepter/Refuser
           │
Utilisateur clique "Accepter"
           │
           ▼
GET /accept-proposal/123
(proposal_id = 123)
           │
           ▼
┌────────────────────────────────────────┐
│ ExchangeController::acceptProposal(123)│
│                                        │
│ - SELECT proposal_id = 123             │
│ - UPDATE status = 'accepted'           │
│                                        │
│ - UPDATE objet 5:                      │
│   user_id = old_proposer               │
│ - UPDATE objet 2:                      │
│   user_id = old_owner                  │
│                                        │
│ - INSERT dans exchange_history x2      │
│ - Rejeter autres propositions          │
│ - redirect avec succès                 │
└────────────────────────────────────────┘
           │
           ▼
ÉCHANGE EFFECTUÉ!
Les propriétaires ont changé ✓
```

## Flux de sécurité

### Avant chaque action utilisateur:

1. **Vérification de session**
   ```php
   if (!isset($_SESSION['user_id'])) {
       Flight::redirect('/login');
   }
   ```

2. **Vérification de propriété** (ex: modifier son objet)
   ```php
   if ($object['user_id'] != $_SESSION['user_id']) {
       Flight::redirect('/error');
   }
   ```

3. **Validation des entrées**
   ```php
   if (empty($title) || empty($category_id)) {
       Flight::redirect('?error=Champs obligatoires');
   }
   ```

4. **Échappement HTML** (dans les vues)
   ```php
   <?= htmlspecialchars($user_input) ?>
   ```

## Base de données - Relations

```
users
  ├─ objects (1:N)
  │  ├─ object_photos (1:N)
  │  └─ exchange_history (1:N) [from_user_id/to_user_id]
  │
  ├─ exchange_proposals (1:N)
  │  ├─ object (N:1)
  │  └─ proposed_object (N:1)
  │
  └─ exchange_history (1:N)

categories
  └─ objects (1:N)
```

## Routes et Méthodes HTTP

```
AUTHENTIFICATION
  GET  /login              - Affiche formulaire
  POST /login              - Traite la connexion
  GET  /register           - Affiche formulaire
  POST /register           - Traite l'inscription
  GET  /logout             - Déconnecte

ACCUEIL
  GET  /                   - Page publique
  GET  /dashboard          - Dashboard utilisateur

OBJETS
  GET  /my-objects         - Liste mes objets
  GET  /add-object         - Formulaire
  POST /add-object         - Crée l'objet
  GET  /edit-object/:id    - Formulaire
  POST /update-object/:id  - Met à jour
  GET  /delete-object/:id  - Supprime
  GET  /objects            - Parcourir tous
  GET  /object-detail/:id  - Détails + historique

ÉCHANGES
  POST /propose-exchange/:id - Propose échange
  GET  /exchanges            - Gère échanges
  GET  /accept-proposal/:id  - Accepte
  GET  /reject-proposal/:id  - Refuse
```

## Résumé
- **17 routes** Pour tous les besoins du frontoffice
- **4 contrôleurs** Organisés par domaine
- **12 vues** Avec Bootstrap 5
- **6 tables** Bien structurées
- **100% dans le frontoffice**

La partie Backoffice (Partie 2) sera construite de façon similaire.

---

**Pour une compréhension détaillée, consultez les fichiers individuels! 🚀**
