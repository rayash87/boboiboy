<?php 
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Boboiboy Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container dashboard">
        <div class="logo" style="width: 120px; height: 120px; font-size: 2.5rem;">🌟</div>
        <h2>Welcome, Hero <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        
        <div class="user-info">
            <h3>🦸 Your Powers:</h3>
            <p><strong>ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <a href="logout.php" class="btn" style="flex: 1;">Logout 🚪</a>
        </div>
    </div>
</body>
</html>
