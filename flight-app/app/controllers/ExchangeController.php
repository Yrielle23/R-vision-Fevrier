<?php

class ExchangeController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Proposer un échange
     */
    public function proposeExchange($object_id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        $proposed_object_id = Flight::request()->data->proposed_object_id ?? 0;

        if (empty($proposed_object_id)) {
            Flight::redirect('/objects/' . $object_id . '?error=Sélectionnez un objet à proposer');
        }

        try {
            // Vérifier que l'objet proposé appartient à l'utilisateur
            $stmt = $this->db->prepare('SELECT user_id FROM objects WHERE id = ?');
            $stmt->execute([$proposed_object_id]);
            $object = $stmt->fetch();

            if (!$object || $object['user_id'] != $_SESSION['user_id']) {
                Flight::redirect('/objects/' . $object_id . '?error=Cet objet ne vous appartient pas');
            }

            // Récupérer le propriétaire de l'objet visé
            $stmt = $this->db->prepare('SELECT user_id FROM objects WHERE id = ?');
            $stmt->execute([$object_id]);
            $target_object = $stmt->fetch();

            if (!$target_object) {
                Flight::redirect('/objects?error=Objet non trouvé');
            }

            // Créer la proposition
            $stmt = $this->db->prepare('
                INSERT INTO exchange_proposals (object_owner_id, object_id, proposer_id, proposed_object_id, status)
                VALUES (?, ?, ?, ?, "pending")
            ');
            $stmt->execute([$target_object['user_id'], $object_id, $_SESSION['user_id'], $proposed_object_id]);

            Flight::redirect('/objects/' . $object_id . '?success=Proposition d\'échange envoyée');
        } catch (Exception $e) {
            Flight::redirect('/objects/' . $object_id . '?error=Erreur lors de la proposition');
        }
    }

    /**
     * Afficher la page des échanges
     */
    public function myExchanges() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        // Propositions reçues
        $stmt = $this->db->prepare('
            SELECT ep.*, 
                   o1.title as object_title, o1.id as object_id,
                   o2.title as proposed_title, o2.id as proposed_id,
                   u.username as proposer_name
            FROM exchange_proposals ep
            LEFT JOIN objects o1 ON ep.object_id = o1.id
            LEFT JOIN objects o2 ON ep.proposed_object_id = o2.id
            LEFT JOIN users u ON ep.proposer_id = u.id
            WHERE ep.object_owner_id = ?
            ORDER BY ep.created_at DESC
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $received_proposals = $stmt->fetchAll();

        // Propositions envoyées
        $stmt = $this->db->prepare('
            SELECT ep.*, 
                   o1.title as object_title, o1.id as object_id,
                   o2.title as proposed_title, o2.id as proposed_id,
                   u.username as owner_name
            FROM exchange_proposals ep
            LEFT JOIN objects o1 ON ep.object_id = o1.id
            LEFT JOIN objects o2 ON ep.proposed_object_id = o2.id
            LEFT JOIN users u ON ep.object_owner_id = u.id
            WHERE ep.proposer_id = ?
            ORDER BY ep.created_at DESC
        ');
        $stmt->execute([$_SESSION['user_id']]);
        $sent_proposals = $stmt->fetchAll();

        renderWithLayout('exchanges/my_exchanges', [
            'received_proposals' => $received_proposals,
            'sent_proposals' => $sent_proposals
        ]);
    }

    /**
     * Accepter une proposition
     */
    public function acceptProposal($proposal_id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        try {
            // Vérifier que la proposition appartient à l'utilisateur
            $stmt = $this->db->prepare('
                SELECT * FROM exchange_proposals 
                WHERE id = ? AND object_owner_id = ?
            ');
            $stmt->execute([$proposal_id, $_SESSION['user_id']]);
            $proposal = $stmt->fetch();

            if (!$proposal) {
                Flight::redirect('/exchanges?error=Proposition non trouvée');
            }

            // Mettre à jour le statut
            $stmt = $this->db->prepare('UPDATE exchange_proposals SET status = "accepted" WHERE id = ?');
            $stmt->execute([$proposal_id]);

            // Changer les propriétaires des objets
            // L'objet du propriétaire va au proposeur
            $stmt = $this->db->prepare('UPDATE objects SET user_id = ? WHERE id = ?');
            $stmt->execute([$proposal['proposer_id'], $proposal['object_id']]);

            // L'objet proposé va au propriétaire
            $stmt = $this->db->prepare('UPDATE objects SET user_id = ? WHERE id = ?');
            $stmt->execute([$proposal['object_owner_id'], $proposal['proposed_object_id']]);

            // Créer l'entrée d'historique pour les deux objets
            $stmt = $this->db->prepare('
                INSERT INTO exchange_history (object_id, from_user_id, to_user_id, exchange_proposal_id)
                VALUES (?, ?, ?, ?)
            ');
            $stmt->execute([$proposal['object_id'], $proposal['object_owner_id'], $proposal['proposer_id'], $proposal_id]);
            $stmt->execute([$proposal['proposed_object_id'], $proposal['proposer_id'], $proposal['object_owner_id'], $proposal_id]);

            // Rejeter toutes les autres propositions pour ces objets
            $stmt = $this->db->prepare('
                UPDATE exchange_proposals SET status = "rejected"
                WHERE (object_id IN (?, ?) OR proposed_object_id IN (?, ?))
                AND id != ?
                AND status = "pending"
            ');
            $stmt->execute([
                $proposal['object_id'], $proposal['proposed_object_id'],
                $proposal['object_id'], $proposal['proposed_object_id'],
                $proposal_id
            ]);

            Flight::redirect('/exchanges?success=Échange accepté et finalisé');
        } catch (Exception $e) {
            Flight::redirect('/exchanges?error=Erreur lors de l\'acceptation de la proposition');
        }
    }

    /**
     * Refuser une proposition
     */
    public function rejectProposal($proposal_id) {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
        }

        try {
            $stmt = $this->db->prepare('
                UPDATE exchange_proposals SET status = "rejected"
                WHERE id = ? AND object_owner_id = ?
            ');
            $stmt->execute([$proposal_id, $_SESSION['user_id']]);

            Flight::redirect('/exchanges?success=Proposition refusée');
        } catch (Exception $e) {
            Flight::redirect('/exchanges?error=Erreur lors du refus de la proposition');
        }
    }
}
