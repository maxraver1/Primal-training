<?php
/**
 * Primal Training - Session Controller
 * Handles the "Live War Session" logic for real-time exercise tracking.
 */

require_once '../app/Config/Database.php';
require_once '../app/Helpers/AuthHelper.php';

class SessionController {

    /**
     * Start a new active workout session.
     */
    public function start() {
        requireAuth();
        
        $userId = $_SESSION['user_id'];
        $database = new Database();
        $db = $database->connect();

        // 1. Find user's active program
        $progQuery = "SELECT program_id FROM program_assignments WHERE user_id = :user_id LIMIT 1";
        $progStmt = $db->prepare($progQuery);
        $progStmt->execute([':user_id' => $userId]);
        $assignment = $progStmt->fetch(PDO::FETCH_ASSOC);

        if (!$assignment) {
            header("Location: /initiation");
            exit();
        }

        // 2. Create the session
        $createStmt = $db->prepare("INSERT INTO workout_sessions (user_id, program_id, status) VALUES (:user_id, :program_id, 'active')");
        $createStmt->execute([
            ':user_id' => $userId,
            ':program_id' => $assignment['program_id']
        ]);

        $sessionId = $db->lastInsertId();
        header("Location: /session/active/" . $sessionId);
        exit();
    }

    /**
     * Show the live workout UI.
     */
    public function active($sessionId) {
        requireAuth();
        
        $database = new Database();
        $db = $database->connect();

        // 1. Verify session ownership and status
        $sessQuery = "SELECT * FROM workout_sessions WHERE id = :id AND user_id = :user_id AND status = 'active'";
        $sessStmt = $db->prepare($sessQuery);
        $sessStmt->execute([':id' => $sessionId, ':user_id' => $_SESSION['user_id']]);
        $session = $sessStmt->fetch(PDO::FETCH_ASSOC);

        if (!$session) {
            header("Location: /dashboard");
            exit();
        }

        // 2. Get Program Exercises
        $exQuery = "SELECT * FROM exercises WHERE program_id = :program_id ORDER BY day_number, id";
        $exStmt = $db->prepare($exQuery);
        $exStmt->execute([':program_id' => $session['program_id']]);
        $exercises = $exStmt->fetchAll(PDO::FETCH_ASSOC);

        require_once '../views/layouts/header.php';
        require_once '../views/session_active.php';
        require_once '../views/layouts/footer.php';
    }

    /**
     * Log a single set of an exercise.
     */
    public function logSet() {
        requireAuth();
        verifyCsrfToken($_POST['csrf_token'] ?? '');

        $database = new Database();
        $db = $database->connect();

        $session_id = $_POST['session_id'];
        $exercise_id = $_POST['exercise_id'];
        $set_number = $_POST['set_number'];
        $weight = $_POST['weight'];
        $reps = $_POST['reps'];

        $logStmt = $db->prepare("INSERT INTO workout_logs (session_id, exercise_id, set_number, weight, reps) 
                                VALUES (:session_id, :exercise_id, :set_num, :weight, :reps)");
        $logStmt->execute([
            ':session_id' => $session_id,
            ':exercise_id' => $exercise_id,
            ':set_num' => $set_number,
            ':weight' => $weight,
            ':reps' => $reps
        ]);

        // In a real SPA we'd return JSON, here we just refresh or redirect
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    /**
     * Close the session.
     */
    public function finish($sessionId) {
        requireAuth();
        
        $database = new Database();
        $db = $database->connect();

        $finishStmt = $db->prepare("UPDATE workout_sessions SET status = 'completed', completed_at = CURRENT_TIMESTAMP WHERE id = :id AND user_id = :user_id");
        $finishStmt->execute([':id' => $sessionId, ':user_id' => $_SESSION['user_id']]);

        header("Location: /dashboard?status=completed");
        exit();
    }
}
