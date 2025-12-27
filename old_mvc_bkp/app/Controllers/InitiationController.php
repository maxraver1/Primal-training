<?php
/**
 * Primal Training - Initiation Controller
 * Handles the program generation algorithm and user profiling.
 */

require_once '../app/Config/Database.php';
require_once '../app/Helpers/AuthHelper.php';

class InitiationController {

    /**
     * Show the initiation form.
     */
    public function index() {
        requireAuth();
        
        require_once '../views/layouts/header.php';
        require_once '../views/initiation.php';
        require_once '../views/layouts/footer.php';
    }

    /**
     * Process the initiation data and assign a program.
     */
    public function submit() {
        requireAuth();
        verifyCsrfToken($_POST['csrf_token'] ?? '');

        $userId = $_SESSION['user_id'];
        $age    = (int)$_POST['age'];
        $weight = (int)$_POST['weight'];
        $goal   = $_POST['goal']; // strength, esthetics, endurance
        $days   = (int)$_POST['days'];

        $database = new Database();
        $db = $database->connect();

        try {
            $db->beginTransaction();

            // 1. Save User Profile
            $profileStmt = $db->prepare("INSERT INTO user_profiles (user_id, age, weight, goal, days_available) 
                                        VALUES (:user_id, :age, :weight, :goal, :days)");
            $profileStmt->execute([
                ':user_id' => $userId,
                ':age'     => $age,
                ':weight'  => $weight,
                ':goal'    => $goal,
                ':days'    => $days
            ]);

            // 2. Program Selection Algorithm
            $programName = '';
            if ($goal === 'strength') {
                $programName = 'PRIMAL STRENGTH 5X5';
            } elseif ($goal === 'esthetics') {
                $programName = 'HYPERTROPHY SPLIT';
            } else {
                // Default if endurance or something else
                $programName = 'PRIMAL STRENGTH 5X5';
            }

            // Find the program ID
            $progStmt = $db->prepare("SELECT id FROM programs WHERE name = :name LIMIT 1");
            $progStmt->execute([':name' => $programName]);
            $program = $progStmt->fetch(PDO::FETCH_ASSOC);

            if ($program) {
                // 3. Assign the program
                $assignStmt = $db->prepare("INSERT INTO program_assignments (user_id, program_id, start_date) 
                                           VALUES (:user_id, :program_id, :start_date)");
                $assignStmt->execute([
                    ':user_id'    => $userId,
                    ':program_id' => $program['id'],
                    ':start_date' => date('Y-m-d')
                ]);
            }

            $db->commit();
            header("Location: /dashboard?status=initiated");
            exit();

        } catch (Exception $e) {
            $db->rollBack();
            die("Initiation Error: " . $e->getMessage());
        }
    }
}
