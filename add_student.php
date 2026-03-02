<?php
require_once 'functions.php';
start_secure_session();
include("db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$errors = [];

if(isset($_POST['add'])){
    // verify CSRF token
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        $errors[] = 'Invalid form submission.';
    }

    $student_id = trim($_POST['student_id'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $course_description = trim($_POST['course_description'] ?? '');

    if($student_id === '' || $fullname === '' || $email === '' || $course === ''){
        $errors[] = 'All fields except course description are required.';
    }
    if($email && !validate_email($email)){
        $errors[] = 'Invalid email address.';
    }

    if(empty($errors)){
        // ensure course exists and get its id
        $stmt = $conn->prepare("SELECT id FROM courses WHERE course_name = ?");
        $stmt->bind_param('s', $course);
        $stmt->execute();
        $res = $stmt->get_result();
        if($row = $res->fetch_assoc()){
            $course_id = $row['id'];
        } else {
            // insert new course
            $stmt2 = $conn->prepare("INSERT INTO courses (course_name, course_description) VALUES (?, ?)");
            $stmt2->bind_param('ss', $course, $course_description);
            $stmt2->execute();
            $course_id = $stmt2->insert_id;
            $stmt2->close();
        }
        $stmt->close();

        // insert student record
        $stmt3 = $conn->prepare("INSERT INTO students (student_id, fullname, email, course_id) VALUES (?, ?, ?, ?)");
        $stmt3->bind_param('sssi', $student_id, $fullname, $email, $course_id);
        $stmt3->execute();
        $stmt3->close();

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entity Registration</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .add-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 40px;
            background: rgba(15, 20, 40, 0.8);
            border: 2px solid rgba(0, 229, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 229, 255, 0.2), inset 0 0 20px rgba(0, 229, 255, 0.05);
            position: relative;
            z-index: 2;
        }

        .add-container h2 {
            color: #00e5ff;
            font-size: 24px;
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
            text-transform: uppercase;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #00e5ff;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid rgba(0, 229, 255, 0.3);
            padding: 8px 15px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(0, 229, 255, 0.1);
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.3);
        }

        .errors {
            background: rgba(255, 68, 68, 0.1);
            border: 1px solid rgba(255, 68, 68, 0.3);
            padding: 15px;
            margin: 20px 0;
            border-radius: 0;
            color: #ff4444;
            font-size: 12px;
            line-height: 1.6;
        }

        .errors li {
            margin: 5px 0;
        }
    </style>
</head>
<body>

<div class="add-container">
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    <h2>Add Student</h2>

    <?php if(!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?= escape($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
        
        <div class="form-group">
            <input type="text" name="student_id" placeholder="Student ID" value="<?= escape($_POST['student_id'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <input type="text" name="fullname" placeholder="Full Name" value="<?= escape($_POST['fullname'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="<?= escape($_POST['email'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <input type="text" name="course" placeholder="Course" value="<?= escape($_POST['course'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <input type="text" name="course_description" placeholder="Course Description" value="<?= escape($_POST['course_description'] ?? '') ?>">
        </div>
        
        <button name="add" type="submit">Register Entity</button>
    </form>
</div>

</body>
</html>
