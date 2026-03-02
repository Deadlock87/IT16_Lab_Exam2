<?php
require_once 'functions.php';
start_secure_session();
include("db.php");

$loginError = '';

if(isset($_POST['login'])){
    // basic input validation / sanitization
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === ''){
        $loginError = 'Username and password are required.';
    } else {
        // prepare statement to avoid SQL injection
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result && $row = $result->fetch_assoc()){
            $hashed = $row['password'];
            if(password_verify($password, $hashed)){
                // regenerate session id to prevent fixation
                session_regenerate_id(true);
                $_SESSION['user'] = $username;
                header("Location: dashboard.php");
                exit();
            } elseif($password === $hashed) {
                // legacy plaintext password - migrate to hashed
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->bind_param('si', $newHash, $row['id']);
                $update->execute();
                $update->close();

                session_regenerate_id(true);
                $_SESSION['user'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $loginError = 'Invalid credentials.';
            }
        } else {
            $loginError = 'Invalid credentials.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Terminal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login">

<div class="container">
    <h2>LOGIN</h2>

    <?php if($loginError): ?>
        <div class="error-message"><?= escape($loginError) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <input type="text" name="username" placeholder="USERNAME" value="<?= escape($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="PASSWORD" required>
        </div>
        <button name="login" type="submit">Login</button>
    </form>
</div>

</body>
</html>
