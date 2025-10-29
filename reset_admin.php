<?php
// Admin Password Reset Tool
// IMPORTANT: Delete this file after use for security!

require_once 'config/db.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'];
    
    if (!empty($new_password)) {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        try {
            // Check if admin user exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = 'admin'");
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                // Update existing admin password
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
                $stmt->execute([$hashed_password]);
                $message = "Admin password has been updated successfully!";
                $success = true;
            } else {
                // Create new admin user
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@moviereview.com', ?, 'admin')");
                $stmt->execute([$hashed_password]);
                $message = "Admin user has been created successfully!";
                $success = true;
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please enter a password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">🔧 Admin Password Reset Tool</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <strong>⚠️ Security Warning:</strong> Delete this file (reset_admin.php) after use!
                        </div>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-info">
                                <strong>Login Credentials:</strong><br>
                                Username: <code>admin</code><br>
                                Password: <code><?php echo htmlspecialchars($_POST['new_password']); ?></code>
                            </div>
                            <a href="login.php" class="btn btn-success w-100">Go to Login Page</a>
                        <?php else: ?>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">New Admin Password</label>
                                    <input type="text" class="form-control" id="new_password" name="new_password" 
                                           value="admin123" required>
                                    <small class="form-text text-muted">Default is "admin123" - you can change it</small>
                                </div>
                                
                                <button type="submit" class="btn btn-danger w-100">
                                    Reset Admin Password
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer text-muted">
                        <small>Remember to delete this file after resetting the password!</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
