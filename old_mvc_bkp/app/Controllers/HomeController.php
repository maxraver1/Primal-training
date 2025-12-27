<?php

class HomeController {
    public function index() {
        // 1. Load the Header
        require_once '../views/layouts/header.php';

        // 2. Load the Home View
        require_once '../views/home.php';

        // 3. Load the Footer
        require_once '../views/layouts/footer.php';
    }
}