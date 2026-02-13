<?php

class HomeController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Afficher la page d'accueil
     */
    public function index() {
        if (isset($_SESSION['user_id'])) {
            Flight::redirect('/dashboard');
        }

        // Récupérer quelques objets récents pour l'aperçu
        $stmt = $this->db->query('
            SELECT o.*, c.name as category_name, u.username,
                   GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN categories c ON o.category_id = c.id
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN object_photos op ON o.id = op.object_id
            GROUP BY o.id
            ORDER BY o.created_at DESC
            LIMIT 6
        ');
        $recent_objects = $stmt->fetchAll();

        renderWithLayout('home/index', ['recent_objects' => $recent_objects]);
    }

    /**
     * Afficher le dashboard
     */
    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        // Compter les objets de l'utilisateur
        $stmt = $this->db->prepare('SELECT COUNT(*) as count FROM objects WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $my_objects_count = $stmt->fetch()['count'];

        // Compter les propositions en attente
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count FROM exchange_proposals 
            WHERE object_owner_id = ? AND status = "pending"
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $pending_proposals_count = $stmt->fetch()['count'];

        // Compter les échanges réussis
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count FROM exchange_history 
            WHERE from_user_id = ? OR to_user_id = ?
        ');
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
        $successful_exchanges_count = $stmt->fetch()['count'];

        renderWithLayout('home/dashboard', [
            'my_objects_count' => $my_objects_count,
            'pending_proposals_count' => $pending_proposals_count,
            'successful_exchanges_count' => $successful_exchanges_count
        ]);
    }
}
