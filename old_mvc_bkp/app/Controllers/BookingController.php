<?php

require_once '../app/Config/Database.php';
require_once '../app/Models/User.php';

class BookingController {
    public function index() {
        // 1. Load the Header
        require_once '../views/layouts/header.php';

        // 2. Load the Booking View
        require_once '../views/book.php';

        // 3. Load the Footer
        require_once '../views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->connect();

            $user = new User($db);

            // Get form data
            $user->first_name = $_POST['first_name'] ?? '';
            $user->last_name = $_POST['last_name'] ?? '';
            $user->email = $_POST['email'] ?? '';
            $user->class_type = $_POST['class_type'] ?? '';

            if ($user->create()) {
                // Success - Redirect home or show success message
                header("Location: /?status=success");
                exit();
            } else {
                echo "Unable to complete reservation. Please try again.";
            }
        }
    }
}