<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Resume Matcher</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <h2>Login</h2>
            <p class="subtitle">Welcome back!</p>
            
            <?php
            include('config.php');
            session_start();
            
            // Check if already logged in
            if (isset($_SESSION['user'])) {
                header('Location: dashboard/index.php');
                exit();
            }
            
            $error = '';
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $email = $conn->real_escape_string(trim($_POST['email']));
                $password = trim($_POST['password']);
                
                if (empty($email) || empty($password)) {
                    $error = "Please enter both email and password.";
                } else {
                    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
                    
                    if ($res->num_rows > 0) {
                        $user = $res->fetch_assoc();
                        
                        if (password_verify($password, $user['password'])) {
                            $_SESSION['user'] = $user['id'];
                            $_SESSION['name'] = $user['name'];
                            $_SESSION['email'] = $user['email'];
                            header('Location: dashboard/index.php');
                            exit();
                        } else {
                            $error = "Invalid password.";
                        }
                    } else {
                        $error = "Email not found.";
                    }
                }
            }
            ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <p class="auth-footer">
                Don't have an account? <a href="register.php">Register here</a>
            </p>
            
            <div class="demo-credentials">
                <p><strong>Demo Login:</strong></p>
                <p>Email: elamathi@gmail.com</p>
                <p>Password: ila@2006</p>
            </div>
        </div>
    </div>
</body>
</html>
