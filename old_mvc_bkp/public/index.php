<?php
session_start();

// 1. Load the Controllers
require_once '../app/Controllers/HomeController.php';
require_once '../app/Controllers/BookingController.php';
require_once '../app/Controllers/CoachController.php';
require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/DashboardController.php';
require_once '../app/Controllers/InitiationController.php';
require_once '../app/Controllers/SessionController.php';

// Load Security Helpers
require_once '../app/Helpers/AuthHelper.php';

// 2. Simple Routing Logic
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($url === '/' || $url === '/index.php') {
    $controller = new HomeController();
    $controller->index();
} elseif ($url === '/reserve') {
    $controller = new BookingController();
    $controller->index();
} elseif ($url === '/coaches') {
    $controller = new CoachController();
    $controller->index();
} elseif ($url === '/coach/dashboard') {
    $controller = new CoachController();
    $controller->dashboard();
} elseif ($url === '/coach/update-profile') {
    $controller = new CoachController();
    $controller->updateProfile();
} elseif ($url === '/login') {
    $controller = new AuthController();
    $controller->showLogin();
} elseif ($url === '/register') {
    $controller = new AuthController();
    $controller->showRegister();
} elseif ($url === '/initiation') {
    $controller = new InitiationController();
    $controller->index();
} elseif ($url === '/submit-initiation') {
    $controller = new InitiationController();
    $controller->submit();
} elseif ($url === '/dashboard') {
    $controller = new DashboardController();
    $controller->index();
} elseif ($url === '/session/start') {
    $controller = new SessionController();
    $controller->start();
} elseif (preg_match('/^\/session\/active\/(\d+)$/', $url, $matches)) {
    $controller = new SessionController();
    $controller->active($matches[1]);
} elseif ($url === '/session/log-set') {
    $controller = new SessionController();
    $controller->logSet();
} elseif (preg_match('/^\/session\/finish\/(\d+)$/', $url, $matches)) {
    $controller = new SessionController();
    $controller->finish($matches[1]);
} elseif ($url === '/logout') {
    $controller = new AuthController();
    $controller->logout();
} elseif ($url === '/handle-register') {
    $controller = new AuthController();
    $controller->handleRegister();
} elseif ($url === '/handle-login') {
    $controller = new AuthController();
    $controller->handleLogin();
} elseif ($url === '/submit-booking') {
    $controller = new BookingController();
    $controller->store();
} else {
    http_response_code(404);
    echo "404 - Page Not Found";
}