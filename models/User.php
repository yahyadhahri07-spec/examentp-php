<?php

class User {
    private $db;
    private $table = 'users';

    public $id;
    public $nom;
    public $email;
    public $mot_de_passe;
    public $role;
    public $telephone;

    public function __construct($db) {
        $this->db = $db;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table . " (nom, email, mot_de_passe, role, telephone) VALUES (:nom, :email, :mot_de_passe, :role, :telephone)";
        $stmt = $this->db->prepare($query);

        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->role = htmlspecialchars(strip_tags($this->role));
        $this->telephone = htmlspecialchars(strip_tags($this->telephone));

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':mot_de_passe', $this->mot_de_passe);
        $stmt->bindParam(':role', $this->role);
        $stmt->bindParam(':telephone', $this->telephone);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($row = $stmt->fetch()) {
            if (password_verify($password, $row['mot_de_passe'])) {
                return $row;
            }
        }
        return false;
    }

    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function getById($id) {
        $query = "SELECT id, nom, email, role, telephone, date_creation FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
}
