<?php

class Trip {
    private $db;
    private $table = 'trips';

    public $id;
    public $conducteur_id;
    public $depart;
    public $arrivee;
    public $date_trajet;
    public $prix;
    public $places;
    public $description;
    public $statut;

    public function __construct($db) {
        $this->db = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (conducteur_id, depart, arrivee, date_trajet, prix, places, description) VALUES (:conducteur_id, :depart, :arrivee, :date_trajet, :prix, :places, :description)";
        $stmt = $this->db->prepare($query);

        $this->depart = htmlspecialchars(strip_tags($this->depart));
        $this->arrivee = htmlspecialchars(strip_tags($this->arrivee));
        $this->description = htmlspecialchars(strip_tags($this->description));

        $stmt->bindParam(':conducteur_id', $this->conducteur_id, PDO::PARAM_INT);
        $stmt->bindParam(':depart', $this->depart);
        $stmt->bindParam(':arrivee', $this->arrivee);
        $stmt->bindParam(':date_trajet', $this->date_trajet);
        $stmt->bindParam(':prix', $this->prix);
        $stmt->bindParam(':places', $this->places, PDO::PARAM_INT);
        $stmt->bindParam(':description', $this->description);

        return $stmt->execute();
    }

    public function getAllAvailable() {
        $query = "SELECT t.*, t.conducteur_id, u.nom as conducteur_nom FROM " . $this->table . " t JOIN users u ON t.conducteur_id = u.id WHERE t.statut = 'actif' AND t.date_trajet > NOW() ORDER BY t.date_trajet ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT t.*, u.nom as conducteur_nom, u.email as conducteur_email, u.telephone as conducteur_telephone FROM " . $this->table . " t JOIN users u ON t.conducteur_id = u.id WHERE t.id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getByConducteur($conducteur_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE conducteur_id = :conducteur_id ORDER BY date_trajet DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':conducteur_id', $conducteur_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updatePlaces($id, $places_reservees) {
        $query = "UPDATE " . $this->table . " SET places = places - :places_reservees WHERE id = :id AND places >= :places_reservees";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':places_reservees', $places_reservees, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->checkAndUpdateStatus($id);
            return true;
        }
        return false;
    }

    private function checkAndUpdateStatus($id) {
        $trip = $this->getById($id);
        if ($trip && $trip['places'] <= 0) {
            $query = "UPDATE " . $this->table . " SET statut = 'complet' WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
    }

    public function search($depart, $arrivee) {
        $query = "SELECT t.*, t.conducteur_id, u.nom as conducteur_nom FROM " . $this->table . " t JOIN users u ON t.conducteur_id = u.id WHERE t.statut = 'actif' AND t.date_trajet > NOW() AND t.depart LIKE :depart AND t.arrivee LIKE :arrivee ORDER BY t.date_trajet ASC";
        $stmt = $this->db->prepare($query);
        $depart = '%' . $depart . '%';
        $arrivee = '%' . $arrivee . '%';
        $stmt->bindParam(':depart', $depart);
        $stmt->bindParam(':arrivee', $arrivee);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
