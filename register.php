<?php require_once 'config.php'; 
$error = $success = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        
        if ($stmt->execute()) {
            $success = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $error = "Registration failed. Try again.";
        }
    } else {
        $error = "Username or email already exists!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Boboiboy Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="logo">⚡BB⚡</div>
        <h2>Join Boboiboy Team!</h2>
        
        <?php if ($error): ?>
            <div style="color: #ff6b6b; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div style="color: #4ecdc4; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Hero Name</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email Power</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Secret Code</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <button type="submit" class="btn">Join Team!</button>
        </form>
        
        <div class="links">
            Already a hero? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
