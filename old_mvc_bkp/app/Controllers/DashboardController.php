<?php

class DashboardController {
    public function index() {
        // Ensure user is an authenticated trainee
        requireTrainee();

        $userId = $_SESSION['user_id'];
        $database = new Database();
        $db = $database->connect();

        // 1. Fetch Assigned Program
        $progQuery = "SELECT p.*, pa.start_date 
                      FROM program_assignments pa
                      JOIN programs p ON pa.program_id = p.id
                      WHERE pa.user_id = :user_id
                      LIMIT 1";
        $progStmt = $db->prepare($progQuery);
        $progStmt->execute([':user_id' => $userId]);
        $activeProgram = $progStmt->fetch(PDO::FETCH_ASSOC);

        $exercises = [];
        if ($activeProgram) {
            // 2. Fetch Exercises for "Day 1" (Simple logic for now)
            $exQuery = "SELECT * FROM exercises WHERE program_id = :program_id AND day_number = 1";
            $exStmt = $db->prepare($exQuery);
            $exStmt->execute([':program_id' => $activeProgram['id']]);
            $exercises = $exStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require_once '../views/layouts/header.php';
        require_once '../views/dashboard.php';
        require_once '../views/layouts/footer.php';
    }
}
