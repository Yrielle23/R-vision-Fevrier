<?php

class ObjectController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Afficher la page de gestion des objets
     */
    public function myObjects() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $stmt = $this->db->prepare('
            SELECT o.*, c.name as category_name,
                   GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN categories c ON o.category_id = c.id
            LEFT JOIN object_photos op ON o.id = op.object_id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $objects = $stmt->fetchAll();

        renderWithLayout('objects/my_objects', ['objects' => $objects]);
    }

    /**
     * Afficher le formulaire pour ajouter un objet
     */
    public function addObjectPage() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $stmt = $this->db->query('SELECT id, name FROM categories ORDER BY name');
        $categories = $stmt->fetchAll();

        renderWithLayout('objects/add_object', ['categories' => $categories]);
    }

    /**
     * Créer un nouvel objet
     */
    public function addObject() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $title = Flight::request()->data->title ?? '';
        $description = Flight::request()->data->description ?? '';
        $estimated_price = Flight::request()->data->estimated_price ?? 0;
        $category_id = Flight::request()->data->category_id ?? 0;

        if (empty($title) || empty($category_id)) {
            Flight::redirect('/my-objects?error=Le titre et la catégorie sont obligatoires');
        }

        try {
            $stmt = $this->db->prepare('
                INSERT INTO objects (user_id, title, description, estimated_price, category_id)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$_SESSION['user_id'], $title, $description, $estimated_price, $category_id]);
            $object_id = $this->db->lastInsertId();

            // Gérer les uploads de photos
            $this->uploadPhotos($object_id);

            Flight::redirect('/my-objects?success=Objet créé avec succès');
        } catch (Exception $e) {
            Flight::redirect('/my-objects?error=Erreur lors de la création de l\'objet');
        }
    }

    /**
     * Afficher le formulaire de modification
     */
    public function editObjectPage($id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $stmt = $this->db->prepare('
            SELECT o.*, GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN object_photos op ON o.id = op.object_id
            WHERE o.id = ? AND o.user_id = ?
            GROUP BY o.id
        ');
        $stmt->execute([$id, $_SESSION['user_id']]);
        $object = $stmt->fetch();

        if (!$object) {
            Flight::redirect('/my-objects?error=Objet non trouvé');
        }

        $stmt = $this->db->query('SELECT id, name FROM categories ORDER BY name');
        $categories = $stmt->fetchAll();

        $object['photos'] = $object['photos'] ? explode(',', $object['photos']) : [];

        renderWithLayout('objects/edit_object', ['object' => $object, 'categories' => $categories]);
    }

    /**
     * Mettre à jour un objet
     */
    public function updateObject($id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $title = Flight::request()->data->title ?? '';
        $description = Flight::request()->data->description ?? '';
        $estimated_price = Flight::request()->data->estimated_price ?? 0;
        $category_id = Flight::request()->data->category_id ?? 0;

        try {
            $stmt = $this->db->prepare('
                UPDATE objects
                SET title = ?, description = ?, estimated_price = ?, category_id = ?
                WHERE id = ? AND user_id = ?
            ');
            $stmt->execute([$title, $description, $estimated_price, $category_id, $id, $_SESSION['user_id']]);

            // Gérer les uploads de photos
            $this->uploadPhotos($id);

            Flight::redirect('/my-objects?success=Objet mis à jour');
        } catch (Exception $e) {
            Flight::redirect('/my-objects?error=Erreur lors de la mise à jour');
        }
    }

    /**
     * Supprimer un objet
     */
    public function deleteObject($id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        try {
            $stmt = $this->db->prepare('DELETE FROM objects WHERE id = ? AND user_id = ?');
            $stmt->execute([$id, $_SESSION['user_id']]);

            Flight::redirect('/my-objects?success=Objet supprimé');
        } catch (Exception $e) {
            Flight::redirect('/my-objects?error=Erreur lors de la suppression');
        }
    }

    /**
     * Lister tous les objets (pour les autres utilisateurs)
     */
    public function listObjects() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $search = Flight::request()->query->search ?? '';
        $category = Flight::request()->query->category ?? '';

        $query = '
            SELECT o.*, c.name as category_name, u.username,
                   GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN categories c ON o.category_id = c.id
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN object_photos op ON o.id = op.object_id
            WHERE o.user_id != ?
        ';

        $params = [$_SESSION['user_id']];

        if (!empty($search)) {
            $query .= ' AND (o.title LIKE ? OR c.name LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        if (!empty($category)) {
            $query .= ' AND c.id = ?';
            $params[] = $category;
        }

        $query .= ' GROUP BY o.id ORDER BY o.created_at DESC';

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $objects = $stmt->fetchAll();

        // Récupérer les catégories pour le filtre
        $stmt = $this->db->query('SELECT id, name FROM categories ORDER BY name');
        $categories = $stmt->fetchAll();

        renderWithLayout('objects/list_objects', [
            'objects' => $objects,
            'categories' => $categories,
            'search' => $search,
            'category' => $category
        ]);
    }

    /**
     * Afficher les détails d'un objet avec historique
     */
    public function objectDetail($id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $stmt = $this->db->prepare('
            SELECT o.*, c.name as category_name, u.id as owner_id, u.username,
                   GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN categories c ON o.category_id = c.id
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN object_photos op ON o.id = op.object_id
            WHERE o.id = ?
            GROUP BY o.id
        ');
        $stmt->execute([$id]);
        $object = $stmt->fetch();

        if (!$object) {
            Flight::redirect('/objects?error=Objet non trouvé');
        }

        // Récupérer l'historique d'échange
        $stmt = $this->db->prepare('
            SELECT eh.*, uf.username as from_user, ut.username as to_user
            FROM exchange_history eh
            LEFT JOIN users uf ON eh.from_user_id = uf.id
            LEFT JOIN users ut ON eh.to_user_id = ut.id
            WHERE eh.object_id = ?
            ORDER BY eh.exchange_date DESC
        ');
        $stmt->execute([$id]);
        $history = $stmt->fetchAll();

        // Récupérer les objets de l'utilisateur connecté
        $stmt = $this->db->prepare('
            SELECT o.*, GROUP_CONCAT(op.photo_path) as photos
            FROM objects o
            LEFT JOIN object_photos op ON o.id = op.object_id
            WHERE o.user_id = ?
            GROUP BY o.id
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $my_objects = $stmt->fetchAll();

        $object['photos'] = $object['photos'] ? explode(',', $object['photos']) : [];

        renderWithLayout('objects/object_detail', [
            'object' => $object,
            'history' => $history,
            'my_objects' => $my_objects
        ]);
    }

    /**
     * Traiter les uploads de photos
     */
    private function uploadPhotos($object_id) {
        $upload_dir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $files = Flight::request()->files->photos ?? [];
        if (!is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $file) {
            if ($file && $file['size'] > 0) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $ext;
                $filepath = $upload_dir . $filename;

                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    $stmt = $this->db->prepare('INSERT INTO object_photos (object_id, photo_path) VALUES (?, ?)');
                    $stmt->execute([$object_id, '/uploads/' . $filename]);
                }
            }
        }
    }
}
