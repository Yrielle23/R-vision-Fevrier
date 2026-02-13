<?php
// Démarrer la session
session_start();

// Charger l'autoloader de Composer
require __DIR__ . '/../vendor/autoload.php';

// Charger la configuration
$config = require __DIR__ . '/../config/config.php';

// Configuration de base
Flight::set('flight.views.path', __DIR__ . '/../views');
Flight::set('flight.log_errors', $config['app']['debug']);

// === FONCTION POUR RENDRE AVEC LAYOUT ===
function renderWithLayout($view, $data = []) {
    $views_path = __DIR__ . '/../views';
    // Inclure la vue et capturer le contenu
    ob_start();
    extract($data);
    include $views_path . '/' . $view . '.php';
    $content = ob_get_clean();
    
    // Passer le contenu au layout
    $this_content = $content;
    include $views_path . '/layout.php';
}

// === CONFIGURATION DE LA BASE DE DONNÉES ===
try {
    $db_config = $config['database'];
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $db = new PDO($dsn, $db_config['username'], $db_config['password']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Enregistrer la base de données dans Flight
Flight::register('db', 'PDO', [$db]);

// === CHARGER LES CONTRÔLEURS ===
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ObjectController.php';
require_once __DIR__ . '/../app/controllers/ExchangeController.php';

// === INSTANCIER LES CONTRÔLEURS ===
$homeController = new HomeController($db);
$authController = new AuthController($db);
$objectController = new ObjectController($db);
$exchangeController = new ExchangeController($db);

// === ROUTES ACCUEIL ===
Flight::route('/', [$homeController, 'index']);
Flight::route('/dashboard', [$homeController, 'dashboard']);

// === ROUTES AUTHENTIFICATION ===
Flight::route('/login', [$authController, 'loginPage']);
Flight::route('POST /login', [$authController, 'login']);
Flight::route('/register', [$authController, 'registerPage']);
Flight::route('POST /register', [$authController, 'register']);
Flight::route('/logout', [$authController, 'logout']);

// === ROUTES OBJETS ===
Flight::route('/my-objects', [$objectController, 'myObjects']);
Flight::route('/add-object', [$objectController, 'addObjectPage']);
Flight::route('POST /add-object', [$objectController, 'addObject']);
Flight::route('/edit-object/@id', [$objectController, 'editObjectPage']);
Flight::route('POST /update-object/@id', [$objectController, 'updateObject']);
Flight::route('/delete-object/@id', [$objectController, 'deleteObject']);
Flight::route('/objects', [$objectController, 'listObjects']);
Flight::route('/object-detail/@id', [$objectController, 'objectDetail']);

// === ROUTES ÉCHANGES ===
Flight::route('POST /propose-exchange/@object_id', [$exchangeController, 'proposeExchange']);
Flight::route('/exchanges', [$exchangeController, 'myExchanges']);
Flight::route('/accept-proposal/@proposal_id', [$exchangeController, 'acceptProposal']);
Flight::route('/reject-proposal/@proposal_id', [$exchangeController, 'rejectProposal']);

// === ROUTE 404 ===
Flight::map('notFound', function() {
    http_response_code(404);
    Flight::render('404', []);
});

// Démarrer l'application
Flight::start();
