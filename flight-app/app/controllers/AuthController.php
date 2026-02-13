<?php

class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Afficher le formulaire de connexion
     */
    public function loginPage() {
        renderWithLayout('auth/login', []);
    }

    /**
     * Traiter la connexion
     */
    public function login() {
        $email = Flight::request()->data->email ?? '';
        $password = Flight::request()->data->password ?? '';

        if (empty($email) || empty($password)) {
            Flight::redirect('/login?error=Veuillez remplir tous les champs');
        }

        try {
            $stmt = $this->db->prepare('SELECT id, username, email, password FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && hash_equals($user['password'], hash('sha256', $password))) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];

                Flight::redirect('/dashboard');
            } else {
                Flight::redirect('/login?error=Email ou mot de passe incorrect');
            }
        } catch (Exception $e) {
            Flight::redirect('/login?error=Erreur de connexion');
        }
    }

    /**
     * Afficher le formulaire d'inscription
     */
    public function registerPage() {
        renderWithLayout('auth/register', []);
    }

    /**
     * Traiter l'inscription
     */
    public function register() {
        $username = Flight::request()->data->username ?? '';
        $email = Flight::request()->data->email ?? '';
        $password = Flight::request()->data->password ?? '';
        $confirm_password = Flight::request()->data->confirm_password ?? '';

        // Validation
        if (empty($username) || empty($email) || empty($password)) {
            Flight::redirect('/register?error=Tous les champs sont obligatoires');
        }

        if ($password !== $confirm_password) {
            Flight::redirect('/register?error=Les mots de passe ne correspondent pas');
        }

        if (strlen($password) < 6) {
            Flight::redirect('/register?error=Le mot de passe doit contenir au moins 6 caractères');
        }

        try {
            $hashed_password = hash('sha256', $password);

            $stmt = $this->db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, $hashed_password]);

            Flight::redirect('/login?success=Inscription réussie! Vous pouvez maintenant vous connecter');
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                Flight::redirect('/register?error=Cet email ou nom d\'utilisateur est déjà utilisé');
            }
            Flight::redirect('/register?error=Erreur lors de l\'inscription');
        }
    }

    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        Flight::redirect('/?success=Vous avez été déconnecté');
    }
}
