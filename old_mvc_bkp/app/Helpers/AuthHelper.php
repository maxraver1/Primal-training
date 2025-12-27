<?php
/**
 * Primal Training - Auth Helpers
 * Contains utility functions for security, authentication, and CSRF protection.
 */

if (!function_exists('requireAuth')) {
    /**
     * Redirects to login if user is not authenticated.
     */
    function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit();
        }

        // Deep verification: Ensure user still exists in DB (avoids FK errors after migrations)
        require_once dirname(__DIR__) . '/Config/Database.php';
        $database = new Database();
        $db = $database->connect();
        
        $stmt = $db->prepare("SELECT id FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $_SESSION['user_id']]);
        
        if (!$stmt->fetch()) {
            session_destroy();
            header("Location: /login?error=stale_session");
            exit();
        }
    }
}

if (!function_exists('requireCoach')) {
    /**
     * Strictly requires coach role for access.
     */
    function requireCoach() {
        requireAuth();
        if ($_SESSION['user_role'] !== 'coach') {
            header("Location: /dashboard?error=unauthorized");
            exit();
        }
    }
}

if (!function_exists('requireTrainee')) {
    /**
     * Strictly requires trainee role for access.
     */
    function requireTrainee() {
        requireAuth();
        if ($_SESSION['user_role'] !== 'trainee') {
            header("Location: /coach/dashboard");
            exit();
        }
    }
}

if (!function_exists('generateCsrfToken')) {
    /**
     * Generates a unique CSRF token per session if one doesn't exist.
     */
    function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verifyCsrfToken')) {
    /**
     * Verifies that the post-submitted token matches the session token.
     */
    function verifyCsrfToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            header("HTTP/1.1 403 Forbidden");
            die("Error 403: CSRF verification failed. Request blocked.");
        }
    }
}
