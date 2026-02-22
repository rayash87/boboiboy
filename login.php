<?php require_once 'config.php';
$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Wrong username/email or password!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Boboiboy Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="logo">⚡BB⚡</div>
        <h2>Boboiboy Login</h2>
        
        <?php if ($error): ?>
            <div style="color: #ff6b6b; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Hero Name or Email</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Secret Code</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Enter Portal!</button>
        </form>
        
        <div class="links">
            New hero? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>
