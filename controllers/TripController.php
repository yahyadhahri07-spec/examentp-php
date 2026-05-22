<?php

class TripController {
    private $trip;

    public function __construct($db) {
        $this->trip = new Trip($db);
    }

    public function create($conducteur_id, $depart, $arrivee, $date_trajet, $prix, $places, $description) {
        $errors = [];

        if (empty($depart) || empty($arrivee) || empty($date_trajet) || empty($prix) || empty($places)) {
            $errors[] = "Tous les champs sont obligatoires.";
        }

        if (!is_numeric($prix) || $prix <= 0) {
            $errors[] = "Le prix doit être un nombre positif.";
        }

        if (!is_numeric($places) || $places <= 0 || $places > 10) {
            $errors[] = "Le nombre de places doit être entre 1 et 10.";
        }

        $date = new DateTime($date_trajet);
        $now = new DateTime();
        if ($date <= $now) {
            $errors[] = "La date du trajet doit être dans le futur.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        $this->trip->conducteur_id = $conducteur_id;
        $this->trip->depart = $depart;
        $this->trip->arrivee = $arrivee;
        $this->trip->date_trajet = $date_trajet;
        $this->trip->prix = $prix;
        $this->trip->places = $places;
        $this->trip->description = $description;

        if ($this->trip->create()) {
            $_SESSION['success'] = "Trajet créé avec succès !";
            header('Location: index.php?action=dashboard');
            exit;
        }

        return ["Erreur lors de la création du trajet."];
    }

    public function listAll() {
        return $this->trip->getAllAvailable();
    }

    public function getById($id) {
        return $this->trip->getById($id);
    }

    public function search($depart, $arrivee) {
        return $this->trip->search($depart, $arrivee);
    }

    public function getByConducteur($conducteur_id) {
        return $this->trip->getByConducteur($conducteur_id);
    }
}
