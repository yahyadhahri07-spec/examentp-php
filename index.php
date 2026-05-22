<?php
session_start();

require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Trip.php';
require_once 'models/Booking.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/TripController.php';
require_once 'controllers/BookingController.php';

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? 'login';

$errors = [];

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new AuthController($db);
            $errors = $auth->login($_POST['email'], $_POST['password']);
        }
        if (!isset($_SESSION['user_id'])) {
            include 'views/login.php';
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new AuthController($db);
            $errors = $auth->register(
                $_POST['nom'],
                $_POST['email'],
                $_POST['password'],
                $_POST['password_confirm'],
                $_POST['role'],
                $_POST['telephone'] ?? ''
            );
        }
        if (!isset($_SESSION['user_id'])) {
            include 'views/register.php';
        }
        break;

    case 'logout':
        $auth = new AuthController($db);
        $auth->logout();
        break;

    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $tripController = new TripController($db);
        $bookingController = new BookingController($db);

        $mes_trajets = [];
        if ($_SESSION['user_role'] === 'conducteur' || $_SESSION['user_role'] === 'both') {
            $mes_trajets = $tripController->getByConducteur($_SESSION['user_id']);
        }
        $mes_reservations = $bookingController->getMyBookings($_SESSION['user_id']);

        include 'views/dashboard.php';
        break;

    case 'list_trips':
        $tripController = new TripController($db);
        if (!empty($_GET['search_depart']) || !empty($_GET['search_arrivee'])) {
            $trips = $tripController->search($_GET['search_depart'] ?? '', $_GET['search_arrivee'] ?? '');
        } else {
            $trips = $tripController->listAll();
        }
        include 'views/list_trips.php';
        break;

    case 'create_trip':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        if ($_SESSION['user_role'] === 'passager') {
            $errors[] = "Vous devez être conducteur pour proposer un trajet.";
            include 'views/dashboard.php';
            break;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tripController = new TripController($db);
            $errors = $tripController->create(
                $_SESSION['user_id'],
                $_POST['depart'],
                $_POST['arrivee'],
                $_POST['date_trajet'],
                $_POST['prix'],
                $_POST['places'],
                $_POST['description'] ?? ''
            );
        }
        include 'views/create_trip.php';
        break;

    case 'book':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $trajet_id = $_GET['trajet_id'] ?? 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingController = new BookingController($db);
            $errors = $bookingController->book(
                $trajet_id,
                $_SESSION['user_id'],
                $_POST['places_reservees'] ?? 1
            );
        }

        $tripController = new TripController($db);
        $trip = $tripController->getById($trajet_id);
        include 'views/book.php';
        break;

    case 'cancel_booking':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $bookingController = new BookingController($db);
        $errors = $bookingController->cancel($_GET['booking_id'] ?? 0, $_SESSION['user_id']);
        if (!empty($errors)) {
            $_SESSION['error'] = implode(', ', $errors);
        }
        header('Location: index.php?action=dashboard');
        exit;
        break;

    case 'trip_bookings':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $trajet_id = $_GET['trajet_id'] ?? 0;
        $tripController = new TripController($db);
        $bookingController = new BookingController($db);

        $trip = $tripController->getById($trajet_id);

        if (!$trip || $trip['conducteur_id'] != $_SESSION['user_id']) {
            $errors[] = "Accès non autorisé.";
            include 'views/dashboard.php';
            break;
        }

        $bookings = $bookingController->getTripBookings($trajet_id);
        include 'views/trip_bookings.php';
        break;

    default:
        header('Location: index.php?action=login');
        break;
}
