<?php

class BookingController {
    private $booking;

    public function __construct($db) {
        $this->booking = new Booking($db);
    }

    public function book($trajet_id, $passager_id, $places_reservees) {
        $errors = [];

        if (empty($trajet_id) || empty($passager_id) || empty($places_reservees)) {
            $errors[] = "Informations de réservation incomplètes.";
            return $errors;
        }

        if (!is_numeric($places_reservees) || $places_reservees < 1) {
            $errors[] = "Nombre de places invalide.";
            return $errors;
        }

        if ($this->booking->userAlreadyBooked($trajet_id, $passager_id)) {
            $errors[] = "Vous avez déjà réservé ce trajet.";
            return $errors;
        }

        $trip = (new Trip($this->booking->db))->getById($trajet_id);

        if (!$trip) {
            $errors[] = "Trajet introuvable.";
            return $errors;
        }

        if ($trip['conducteur_id'] == $passager_id) {
            $errors[] = "Vous ne pouvez pas réserver votre propre trajet.";
            return $errors;
        }

        if ($trip['places'] < $places_reservees) {
            $errors[] = "Pas assez de places disponibles.";
            return $errors;
        }

        if (!empty($errors)) {
            return $errors;
        }

        $this->booking->trajet_id = $trajet_id;
        $this->booking->passager_id = $passager_id;
        $this->booking->places_reservees = $places_reservees;

        if ($this->booking->create()) {
            $tripModel = new Trip($this->booking->db);
            if ($tripModel->updatePlaces($trajet_id, $places_reservees)) {
                $_SESSION['success'] = "Réservation confirmée !";
                header('Location: index.php?action=dashboard');
                exit;
            }
        }

        return ["Erreur lors de la réservation."];
    }

    public function cancel($booking_id, $passager_id) {
        if ($this->booking->cancel($booking_id, $passager_id)) {
            $_SESSION['success'] = "Réservation annulée.";
            header('Location: index.php?action=dashboard');
            exit;
        }
        return ["Impossible d'annuler cette réservation."];
    }

    public function getMyBookings($passager_id) {
        return $this->booking->getByPassager($passager_id);
    }

    public function getTripBookings($trajet_id) {
        return $this->booking->getBookingsByTrip($trajet_id);
    }
}
