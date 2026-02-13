# Guide d'Installation - Takalo-takalo

## Installation sur Windows

### Prérequis
- **XAMPP** (ou MySQL + PHP 8.0+)
- **Composer** (optionnel mais recommandé)

### Étapes

#### 1. Préparer la base de données
```bash
# Via phpMyAdmin (http://localhost/phpmyadmin)
# Importer le fichier : base/base.sql
# Ou exécuter directement :
mysql -u root exchange < base/base.sql
```

#### 2. Configurer les dossiers
```powershell
cd C:\xampp\htdocs\revision\flight-app
mkdir public\uploads
```

#### 3. Installer les dépendances (si nécessaire)
```powershell
# Si Composer est installé :
composer install

# Sinon, les dépendances sont déjà dans vendor/
```

#### 4. Configurer la base de données
Ouvrez `flight-app/config/config.php` et vérifiez :
```php
'database' => [
    'host' => 'localhost',
    'dbname' => 'exchange',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
]
```

#### 5. Lancer le serveur
```powershell
cd C:\xampp\htdocs\revision\flight-app
C:\xampp\php\php.exe -S localhost:8000 -t public/
```

#### 6. Ajouter les images à la base de données
```sql
DELETE FROM object_photos WHERE object_id IN (1, 2, 3, 4, 5, 6);

INSERT INTO object_photos (object_id, photo_path) VALUES 
(1, '/uploads/pull-laine-et-cachemire-homme-bleu-marine-a2krou-ta28-30-pme531194.1724147855.jpeg.webp'),
(2, '/uploads/harrypotter.jpg'),
(3, '/uploads/matrix.jpg'),
(4, '/uploads/cleancode.jpg'),
(5, '/uploads/raquette.jpg'),
(6, '/uploads/iphone.jpg');
```

#### 7. Accéder à l'application
Ouvrez http://localhost:8000 dans votre navigateur.

---

## Installation sur Linux (Ubuntu/Debian)

### Prérequis
```bash
sudo apt-get update
sudo apt-get install php php-mysql php-cli php-curl php-mbstring
sudo apt-get install mysql-server
sudo apt-get install git curl
```

### Étapes

#### 1. Cloner ou télécharger le projet
```bash
cd /var/www/html
git clone <repository-url> takalo-takalo
# Ou télécharger et extraire le fichier ZIP
cd takalo-takalo/flight-app
```

#### 2. Créer la base de données
```bash
# Lancer MySQL
mysql -u root -p

# Puis exécuter :
CREATE DATABASE exchange CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exchange;
SOURCE /path/to/base/base.sql;
EXIT;
```

Ou directement :
```bash
mysql -u root -p < base/base.sql
```

#### 3. Créer le dossier uploads
```bash
mkdir -p flight-app/public/uploads
chmod 755 flight-app/public/uploads
chmod 755 flight-app/storage
```

#### 4. Configurer les permissions
```bash
sudo chown -R www-data:www-data flight-app/
sudo chmod -R 755 flight-app/
```

#### 5. Configurer la base de données
Ouvrez `flight-app/config/config.php` :
```php
'database' => [
    'host' => 'localhost',
    'dbname' => 'exchange',
    'username' => 'root',
    'password' => 'votre_mot_de_passe',
    'charset' => 'utf8mb4'
]
```

#### 6. Installer les dépendances (optionnel)
```bash
# Si Composer est installé :
curl -sS https://getcomposer.org/installer | php
php composer.phar install

# Sinon, les dépendances sont déjà dans vendor/
```

#### 7. Lancer le serveur
**Option A : Serveur PHP intégré (développement)**
```bash
cd flight-app
php -S localhost:8000 -t public/
```

**Option B : Apache (production)**
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2

# Fichier .htaccess dans flight-app/public/ :
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php [QSA,L]
</IfModule>
```

#### 8. Ajouter les images à la base de données
```bash
mysql -u root -p exchange < <(cat << 'EOF'
DELETE FROM object_photos WHERE object_id IN (1, 2, 3, 4, 5, 6);

INSERT INTO object_photos (object_id, photo_path) VALUES 
(1, '/uploads/pull-laine-et-cachemire-homme-bleu-marine-a2krou-ta28-30-pme531194.1724147855.jpeg.webp'),
(2, '/uploads/harrypotter.jpg'),
(3, '/uploads/matrix.jpg'),
(4, '/uploads/cleancode.jpg'),
(5, '/uploads/raquette.jpg'),
(6, '/uploads/iphone.jpg');
EOF
)
```

#### 9. Accéder à l'application
Ouvrez http://localhost:8000 (ou votre domaine)

---

## Identifiants de test

```
Email: alice@example.com
Mot de passe: password123

Autres utilisateurs:
- bob@example.com
- charlie@example.com
- diana@example.com
```

---

## Dépannage

### Le serveur n'affiche rien
- Vérifiez que `public/index.php` existe
- Vérifiez que la base de données est accessible
- Vérifiez le chemin du serveur : `-t public/`

### Les images ne s'affichent pas
- Vérifiez que les fichiers sont dans `flight-app/public/uploads/`
- Vérifiez que les chemins dans la BD commencent par `/uploads/`
- Vérifiez les permissions (755) sur le dossier uploads

### Erreur de connexion BDD
- Vérifiez que MySQL est en cours d'exécution
- Vérifiez les identifiants dans `config/config.php`
- Vérifiez que la base `exchange` existe

### CSS ne s'affiche pas
- Videz le cache du navigateur (Ctrl+Shift+Delete)
- Rafraîchissez avec Ctrl+F5

---

## Structure du projet

```
flight-app/
├── app/
│   └── controllers/          # Logique métier
├── config/
│   └── config.php            # Configuration BD
├── public/
│   ├── index.php             # Point d'entrée
│   ├── uploads/              # Dossier des images
│   ├── css/
│   │   └── style.css         # Styles
│   └── js/                   # JavaScript
├── views/
│   ├── layout.php            # Template principal
│   ├── auth/                 # Pages de connexion
│   ├── home/                 # Page d'accueil
│   ├── objects/              # Pages des objets
│   └── exchanges/            # Pages des échanges
├── vendor/                   # Dépendances Composer
└── storage/                  # Logs et fichiers temporaires
```

---

## Commandes utiles

### Windows
```powershell
# PHP
C:\xampp\php\php.exe -v

# MySQL
C:\xampp\mysql\bin\mysql -u root -p

# Arrêter le serveur
netstat -ano | findstr :8000
taskkill /PID <PID> /F
```

### Linux
```bash
# PHP
php -v

# MySQL
mysql -u root -p
mysql --version

# Arrêter le serveur
lsof -i :8000
kill -9 <PID>

# Vérifier Apache
sudo systemctl status apache2
```

---

## Notes importantes

- ✅ Le projet utilise **Flight PHP** (framework léger)
- ✅ Les dépendances sont **déjà installées** dans `vendor/`
- ✅ Pas besoin de Node.js ou npm
- ✅ Compatible **PHP 7.4+**
- ✅ Utilise **Bootstrap 5** via CDN

Pour plus d'aide, consultez:
- [Flight PHP Docs](https://flightphp.com/)
- [Bootstrap Docs](https://getbootstrap.com/)
- [MySQL Docs](https://dev.mysql.com/doc/)
