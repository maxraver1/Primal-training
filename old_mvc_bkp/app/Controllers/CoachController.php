<?php
/**
 * Primal Training - Coach Controller
 * Manages the public coaches directory and the private coach dashboard.
 */

require_once '../app/Config/Database.php';
require_once '../app/Helpers/AuthHelper.php';

class CoachController {

    /**
     * Public Coaches Directory
     */
    public function index() {
        $database = new Database();
        $db = $database->connect();

        $query = "SELECT c.*, u.first_name, u.last_name 
                  FROM coaches c 
                  JOIN users u ON c.user_id = u.id";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once '../views/layouts/header.php';
        require_once '../views/coaches.php';
        require_once '../views/layouts/footer.php';
    }

    /**
     * Coach Private Dashboard (COMMAND CENTER)
     */
    public function dashboard() {
        requireCoach();

        $database = new Database();
        $db = $database->connect();

        // 1. Get Coach Bio Info
        $query = "SELECT * FROM coaches WHERE user_id = :user_id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute([':user_id' => $_SESSION['user_id']]);
        $coach = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Get Assigned Trainees
        // Trainee -> Assigned to Program -> Program belongs to this Coach
        $traineeQuery = "SELECT u.first_name, u.last_name, u.email, p.name as program_name, pa.start_date 
                        FROM users u
                        JOIN program_assignments pa ON u.id = pa.user_id
                        JOIN programs p ON pa.program_id = p.id
                        WHERE p.coach_id = :coach_id
                        ORDER BY pa.start_date DESC";
        $tStmt = $db->prepare($traineeQuery);
        $tStmt->execute([':coach_id' => $coach['id']]);
        $trainees = $tStmt->fetchAll(PDO::FETCH_ASSOC);

        require_once '../views/layouts/header.php';
        require_once '../views/coach_dashboard.php';
        require_once '../views/layouts/footer.php';
    }

    /**
     * Handle Profile Update with Image Upload
     */
    public function updateProfile() {
        requireCoach();
        verifyCsrfToken($_POST['csrf_token'] ?? '');

        $userId = $_SESSION['user_id'];
        $specialty = $_POST['specialty'];
        $experience = $_POST['experience_years'];
        $bio = $_POST['bio'];
        $philosophy = $_POST['philosophy'];
        
        $database = new Database();
        $db = $database->connect();

        // Handle Image Upload
        $imageName = $_POST['existing_image'] ?? 'default.jpg';
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
            $targetDir = "uploads/coaches/";
            $fileExtension = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
            $newFileName = "coach_" . $userId . "_" . time() . "." . $fileExtension;
            $targetFile = $targetDir . $newFileName;

            if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
                $imageName = $newFileName;
            }
        }

        $query = "UPDATE coaches 
                  SET specialty = :specialty, 
                      experience_years = :experience, 
                      bio = :bio, 
                      philosophy = :philosophy, 
                      profile_image = :image
                  WHERE user_id = :user_id";
        
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':specialty' => $specialty,
            ':experience' => $experience,
            ':bio' => $bio,
            ':philosophy' => $philosophy,
            ':image' => $imageName,
            ':user_id' => $userId
        ]);

        header("Location: /coach/dashboard?status=updated");
        exit();
    }
}
