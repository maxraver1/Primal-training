<?php
/**
 * Primal Training - Full Database Migration & Seeding
 * This script builds the core tables for the Primal Training ecosystem.
 * Includes Users, Coaches, Programs, Exercises, and Program Assignments.
 */

require_once 'app/Config/Database.php';

$database = new Database();
$db = $database->connect();

if ($db) {
    try {
        echo "🚀 Starting Primal Schema Update...\n";

        // Turn off foreign key checks for clean drops
        $db->exec("SET FOREIGN_KEY_CHECKS = 0");

        // DROP TABLES (In order)
        $db->exec("DROP TABLE IF EXISTS workout_logs");
        $db->exec("DROP TABLE IF EXISTS workout_sessions");
        $db->exec("DROP TABLE IF EXISTS exercises");
        $db->exec("DROP TABLE IF EXISTS program_assignments");
        $db->exec("DROP TABLE IF EXISTS user_profiles");
        $db->exec("DROP TABLE IF EXISTS programs");
        $db->exec("DROP TABLE IF EXISTS coaches");
        $db->exec("DROP TABLE IF EXISTS users");
        $db->exec("DROP TABLE IF EXISTS bookings");

        $db->exec("SET FOREIGN_KEY_CHECKS = 1");
        echo "✅ Old tables cleared.\n";

        // 1. Core Users Table
        $db->exec("CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('trainee', 'coach', 'admin') DEFAULT 'trainee',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        echo "✅ Users table ready.\n";

        // 1.5 Bookings Table (Simple Landing Page Reservations)
        $db->exec("CREATE TABLE bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            class_type VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        echo "✅ Bookings table ready.\n";

        // 2. User Profiles (Stats & Goals)
        $db->exec("CREATE TABLE user_profiles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            age INT,
            weight INT,
            goal ENUM('strength', 'esthetics', 'endurance') NOT NULL,
            experience ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
            days_available INT DEFAULT 3,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ User Profiles table ready.\n";

        // 2. Coaches Profiles Table
        $db->exec("CREATE TABLE IF NOT EXISTS coaches (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            specialty VARCHAR(100),
            experience_years INT,
            bio TEXT,
            profile_image VARCHAR(255),
            philosophy TEXT,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ Coaches table ready.\n";

        // 3. Programs
        $db->exec("CREATE TABLE programs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            coach_id INT,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            difficulty ENUM('beginner', 'intermediate', 'advanced'),
            focus VARCHAR(50),
            FOREIGN KEY (coach_id) REFERENCES coaches(id) ON DELETE SET NULL
        ) ENGINE=InnoDB");
        echo "✅ Programs table ready.\n";

        // 4. Program Assignments (Links User to Program)
        $db->exec("CREATE TABLE program_assignments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            program_id INT NOT NULL,
            start_date DATE NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ Program Assignments table ready.\n";

        // 5. Exercises
        $db->exec("CREATE TABLE exercises (
            id INT AUTO_INCREMENT PRIMARY KEY,
            program_id INT NOT NULL,
            day_number INT NOT NULL,
            exercise_name VARCHAR(100) NOT NULL,
            sets INT DEFAULT 3,
            reps VARCHAR(50) DEFAULT '10',
            FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ Exercises table ready.\n";

        // --- SEEDING DUMMY DATA ---
        // 6. Workout Sessions (Tracking individual gym visits)
        $db->exec("CREATE TABLE workout_sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            program_id INT NOT NULL,
            status ENUM('active', 'completed') DEFAULT 'active',
            started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            completed_at TIMESTAMP NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ Workout Sessions table ready.\n";

        // 7. Workout Logs (Specific sets/reps recorded)
        $db->exec("CREATE TABLE workout_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            session_id INT NOT NULL,
            exercise_id INT NOT NULL,
            set_number INT NOT NULL,
            weight DECIMAL(10, 2),
            reps INT,
            FOREIGN KEY (session_id) REFERENCES workout_sessions(id) ON DELETE CASCADE,
            FOREIGN KEY (exercise_id) REFERENCES exercises(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        echo "✅ Workout Logs table ready.\n";

        echo "\n🌱 Seeding Users & Coaches...\n";

        // Seed Coach 1 User
        $pass = password_hash('coach123', PASSWORD_BCRYPT);
        $db->exec("INSERT INTO users (first_name, last_name, email, password, role) VALUES 
            ('Marcus', 'Reed', 'marcus@primal.com', '$pass', 'coach'),
            ('Elena', 'Voss', 'elena@primal.com', '$pass', 'coach')");
        
        $marcusId = $db->query("SELECT id FROM users WHERE email = 'marcus@primal.com'")->fetchColumn();
        $elenaId = $db->query("SELECT id FROM users WHERE email = 'elena@primal.com'")->fetchColumn();

        // Seed Coaches
        $db->exec("INSERT INTO coaches (user_id, specialty, experience_years, bio, profile_image, philosophy) VALUES 
            ($marcusId, 'Strength Lead', 10, 'Specializing in compound movements and mechanical leverage.', 'coach_marcus.png', 'Master the basics, build the engine.'),
            ($elenaId, 'Mobility Expert', 8, 'Focused on bulletproofing joints and expanding range of motion.', 'coach_elena.png', 'Strength is useless if you can\'t move.')");

        echo "✅ Coaches seeded.\n";

        echo "\n🌱 Seeding Program Templates...\n";

        // Seed Program 1: Strength (Assigned to Marcus)
        $marcusCoachId = $db->query("SELECT id FROM coaches WHERE user_id = $marcusId")->fetchColumn();
        $db->exec("INSERT INTO programs (coach_id, name, description, difficulty, focus) VALUES 
            ($marcusCoachId, 'PRIMAL STRENGTH 5X5', 'Classic compound-heavy strength builder for power athletes.', 'beginner', 'STRENGTH')");
        $progId1 = $db->lastInsertId();

        // Seed Exercises for Strength
        $db->exec("INSERT INTO exercises (program_id, day_number, exercise_name, sets, reps) VALUES 
            ($progId1, 1, 'Back Squat', 5, '5'),
            ($progId1, 1, 'Bench Press', 5, '5'),
            ($progId1, 1, 'Barbell Row', 5, '5'),
            ($progId1, 2, 'Deadlift', 1, '5'),
            ($progId1, 2, 'Shoulder Press', 5, '5'),
            ($progId1, 2, 'Pull Ups', 3, 'AMRAP')");

        // Seed Program 2: Esthetics (Assigned to Elena)
        $elenaCoachId = $db->query("SELECT id FROM coaches WHERE user_id = $elenaId")->fetchColumn();
        $db->exec("INSERT INTO programs (coach_id, name, description, difficulty, focus) VALUES 
            ($elenaCoachId, 'HYPERTROPHY SPLIT', 'Designed for muscle density and visual definition.', 'intermediate', 'ESTHETICS')");
        $progId2 = $db->lastInsertId();

        // Seed Exercises for Esthetics
        $db->exec("INSERT INTO exercises (program_id, day_number, exercise_name, sets, reps) VALUES 
            ($progId2, 1, 'Dumbbell Incline Press', 4, '12'),
            ($progId2, 1, 'Cable Chest Flys', 4, '15'),
            ($progId2, 1, 'Lateral Raises', 4, '20'),
            ($progId2, 2, 'Barbell Bicep Curls', 3, '12'),
            ($progId2, 2, 'Tricep Extensions', 3, '15')");

        echo "✅ Seeding complete.\n";
        echo "\n🔥 Database Migration Finished Successfully!";

    } catch (PDOException $e) {
        die("❌ Migration Failed: " . $e->getMessage());
    }
}
