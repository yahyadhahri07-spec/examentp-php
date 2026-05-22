<?php

class Booking {
    private $db;
    private $table = 'bookings';

    public $id;
    public $trajet_id;
    public $passager_id;
    public $places_reservees;
    public $statut;

    public function __construct($db) {
        $this->db = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (trajet_id, passager_id, places_reservees) VALUES (:trajet_id, :passager_id, :places_reservees)";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':trajet_id', $this->trajet_id, PDO::PARAM_INT);
        $stmt->bindParam(':passager_id', $this->passager_id, PDO::PARAM_INT);
        $stmt->bindParam(':places_reservees', $this->places_reservees, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getByPassager($passager_id) {
        $query = "SELECT b.*, t.depart, t.arrivee, t.date_trajet, t.prix, u.nom as conducteur_nom FROM " . $this->table . " b JOIN trips t ON b.trajet_id = t.id JOIN users u ON t.conducteur_id = u.id WHERE b.passager_id = :passager_id ORDER BY b.date_creation DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':passager_id', $passager_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function cancel($id, $passager_id) {
        $query = "UPDATE " . $this->table . " SET statut = 'annule' WHERE id = :id AND passager_id = :passager_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':passager_id', $passager_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $booking = $this->getById($id);
            if ($booking) {
                $this->restorePlaces($booking['trajet_id'], $booking['places_reservees']);
            }
            return true;
        }
        return false;
    }

    private function restorePlaces($trajet_id, $places) {
        $query = "UPDATE trips SET places = places + :places, statut = 'actif' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $trajet_id, PDO::PARAM_INT);
        $stmt->bindParam(':places', $places, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function userAlreadyBooked($trajet_id, $passager_id) {
        $query = "SELECT id FROM " . $this->table . " WHERE trajet_id = :trajet_id AND passager_id = :passager_id AND statut = 'confirme' LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':trajet_id', $trajet_id, PDO::PARAM_INT);
        $stmt->bindParam(':passager_id', $passager_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function getBookingsByTrip($trajet_id) {
        $query = "SELECT b.*, u.nom as passager_nom, u.email as passager_email FROM " . $this->table . " b JOIN users u ON b.passager_id = u.id WHERE b.trajet_id = :trajet_id ORDER BY b.date_creation DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':trajet_id', $trajet_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
