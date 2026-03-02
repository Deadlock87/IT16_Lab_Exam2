<?php
require_once 'functions.php';
start_secure_session();
include("db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-header {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            position: relative;
            z-index: 2;
        }

        .dashboard-header h2 {
            color: #00e5ff;
            font-size: 32px;
            font-weight: 300;
            letter-spacing: 3px;
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .nav-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .nav-controls a, .nav-controls button {
            padding: 10px 25px;
            background: rgba(0, 229, 255, 0.15);
            border: 1.5px solid #00e5ff;
            color: #00e5ff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.4s ease;
            text-transform: uppercase;
            border-radius: 0;
        }

        .nav-controls a:hover, .nav-controls button:hover {
            background: rgba(0, 229, 255, 0.25);
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.5);
        }

        .table-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(15, 20, 40, 0.8);
            border: 2px solid rgba(0, 229, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 229, 255, 0.2), inset 0 0 20px rgba(0, 229, 255, 0.05);
            position: relative;
            z-index: 2;
        }

        .table-container h3 {
            color: #00e5ff;
            font-size: 18px;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
            text-shadow: 0 0 8px rgba(0, 229, 255, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #00e5ff;
            font-size: 13px;
        }

        table th {
            border: 1px solid rgba(0, 229, 255, 0.3);
            padding: 12px;
            background: rgba(0, 229, 255, 0.08);
            text-align: left;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        table td {
            border: 1px solid rgba(0, 229, 255, 0.2);
            padding: 12px;
            transition: background 0.3s ease;
        }

        table tr:hover td {
            background: rgba(0, 229, 255, 0.05);
        }

        table button {
            padding: 6px 12px;
            font-size: 11px;
            margin: 0;
            width: auto;
        }
    </style>
</head>
<body>

<div class="dashboard-header">
    <h2>Welcome <?= escape($_SESSION['user']); ?></h2>
    <div class="nav-controls">
        <a href="add_student.php" class="btn-add">Add Student</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="table-container">
    <h3>Entity Database</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php
        // use prepared statement just for demonstration (no parameters needed)
        $stmt = $conn->prepare("SELECT s.id, s.student_id, s.fullname, s.email, c.course_name AS course
                                FROM students s
                                LEFT JOIN courses c ON s.course_id = c.id");
        $stmt->execute();
        $result = $stmt->get_result();

        while($row = $result->fetch_assoc()){
        ?>
        <tr>
            <td><?= escape($row['id']); ?></td>
            <td><?= escape($row['student_id']); ?></td>
            <td><?= escape($row['fullname']); ?></td>
            <td><?= escape($row['email']); ?></td>
            <td><?= escape($row['course']); ?></td>
            <td>
                <form method="POST" action="delete_student.php" onsubmit="return confirm('Confirm deletion?');" style="display:inline;">
                    <input type="hidden" name="id" value="<?= escape($row['id']); ?>">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        <?php } 
        $stmt->close(); ?>

    </table>
</div>

</body>
</html>
