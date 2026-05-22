<?php

class AuthController {
    private $user;

    public function __construct($db) {
        $this->user = new User($db);
    }

    public function register($nom, $email, $password, $password_confirm, $role, $telephone) {
        $errors = [];

        if (empty($nom) || empty($email) || empty($password) || empty($password_confirm)) {
            $errors[] = "Tous les champs obligatoires doivent être remplis.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email invalide.";
        }

        if ($this->user->emailExists($email)) {
            $errors[] = "Cet email est déjà utilisé.";
        }

        if (strlen($password) < 6) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        }

        if ($password !== $password_confirm) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        $this->user->nom = $nom;
        $this->user->email = $email;
        $this->user->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $this->user->role = $role;
        $this->user->telephone = $telephone;

        if ($this->user->register()) {
            $_SESSION['user_id'] = $this->user->id;
            $_SESSION['user_nom'] = $this->user->nom;
            $_SESSION['user_role'] = $this->user->role;
            header('Location: index.php?action=dashboard');
            exit;
        }

        return ["Erreur lors de l'inscription."];
    }

    public function login($email, $password) {
        $errors = [];

        if (empty($email) || empty($password)) {
            $errors[] = "Veuillez remplir tous les champs.";
            return $errors;
        }

        $user = $this->user->login($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: index.php?action=dashboard');
            exit;
        }

        $errors[] = "Email ou mot de passe incorrect.";
        return $errors;
    }

    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
