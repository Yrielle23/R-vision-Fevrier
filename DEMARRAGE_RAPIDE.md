# Guide de démarrage rapide - Takalo-takalo

## 🚀 Mise en route en 5 minutes

### 1. Préparer la base de données

Ouvrez votre client MySQL (phpMyAdmin, Workbench, ou CLI) et exécutez:

```sql
-- Le fichier base/base.sql contient toutes les créations de tables et données de test
-- Importer le fichier directement ou exécuter :
mysql -u root -p exchange < base/base.sql
```

### 2. Configurer la connexion

Ouvrez `flight-app/config/config.php` et vérifiez:

```php
'database' => [
    'host' => 'localhost',          // Votre hôte MySQL
    'dbname' => 'exchange',         // Nom de la base
    'username' => 'root',           // Utilisateur MySQL
    'password' => '',               // Mot de passe MySQL
    'charset' => 'utf8mb4'
]
```

### 3. Créer le dossier uploads

```bash
mkdir flight-app/public/uploads
```

### 4. Lancer le serveur

```bash
cd flight-app
php -S localhost:8000 -t public/
```

### 5. Accéder à l'application

Ouvrez http://localhost:8000 dans votre navigateur

## 📝 Identifiants de test

Pour tester rapidement, connectez-vous avec:

- **Email**: alice@example.com
- **Mot de passe**: password123

Ou plusieurs autres utilisateurs:
- bob@example.com
- charlie@example.com
- diana@example.com

Tous avec le mot de passe: `password123`

## 🎯 Parcours utilisateur de test

1. **Allez sur la page d'accueil** (/)
   - Vous voyez un aperçu du site et les derniers objets

2. **Connectez-vous**
   - Email: alice@example.com
   - Password: password123

3. **Accédez à votre dashboard** (/dashboard)
   - Vous voyez vos statistiques

4. **Explorez vos objets** (/my-objects)
   - Voyez les objets d'Alice (Pull, Livre Harry Potter)

5. **Parcourez les autres objets** (/objects)
   - Voyez tous les objets des autres utilisateurs
   - Testez la recherche et les filtres

6. **Consultez un objet** (/object-detail/2)
   - Voyez les détails, les photos, l'historique

7. **Proposez un échange**
   - Sélectionnez un de vos objets pour échanger

8. **Gérez vos échanges** (/exchanges)
   - Acceptez ou refusez les propositions

## 🐛 Dépannage

### Erreur: "Erreur de connexion à la base de données"
- Vérifiez que MySQL est démarré
- Vérifiez les paramètres dans `config/config.php`
- Vérifiez que la base de données `exchange` existe

### Erreur: "Le dossier uploads n'existe pas"
```bash
mkdir -p flight-app/public/uploads
chmod 755 flight-app/public/uploads
```

### Les photos ne s'upload pas
- Vérifiez que le dossier `uploads` existe et a les bonnes permissions
- Vérifiez la taille du fichier (max 5MB par défaut)

### Erreur 404 sur les routes
- Vérifiez que vous accédez via `localhost:8000` et non directement au fichier
- Vérifiez que le serveur PHP est en cours d'exécution

## 📦 Dépendances installées

Les dépendances Composer sont déjà installées:
- flightphp/core - Framework PHP léger

Aucune installation supplémentaire nécessaire!

## 🎨 Personnaliser

### Modifier les couleurs
Ouvrez `flight-app/views/layout.php` et changez:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
}
```

### Ajouter votre nom dans le footer
Ouvrez `flight-app/views/layout.php` et modifiez:
```html
<p>Développé par: <br>
<em>Votre Nom - Votre Num ETU</em></p>
```

## 📂 Structure des fichiers à modifier

- `/config/config.php` - Paramètres de la base de données
- `/views/layout.php` - Template principal (footer, navigation)
- `/views/...` - Toutes les autres vues
- `/app/controllers/...` - Logique métier

## ✅ Checklist du Frontoffice

- [x] Inscription et connexion
- [x] Gestion des objets (CRUD)
- [x] Upload de photos
- [x] Liste des objets avec recherche
- [x] Fiche objet détaillée
- [x] Propositions d'échange
- [x] Acceptation/refus des propositions
- [x] Historique d'appartenance
- [x] Dashboard utilisateur
- [x] Filtrage par catégorie

## 🔗 Liens utiles

- [Flight PHP Documentation](https://flightphp.com/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

**Besoin d'aide?** Consultez le README.md pour plus d'informations.
