<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Resume Matcher</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <h2>Register</h2>
            <p class="subtitle">Create your account</p>
            
            <?php
            include('config.php');
            
            $error = '';
            $success = '';
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $name = $conn->real_escape_string(trim($_POST['name']));
                $email = $conn->real_escape_string(trim($_POST['email']));
                $password = trim($_POST['password']);
                $confirm_password = trim($_POST['confirm_password']);
                
                // Validation
                if (empty($name) || empty($email) || empty($password)) {
                    $error = "All fields are required.";
                } elseif ($password !== $confirm_password) {
                    $error = "Passwords do not match.";
                } elseif (strlen($password) < 6) {
                    $error = "Password must be at least 6 characters.";
                } else {
                    // Check if email already exists
                    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
                    if ($check->num_rows > 0) {
                        $error = "Email already registered.";
                    } else {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$hashed_password')";
                        
                        if ($conn->query($sql)) {
                            $success = "Registration successful! Redirecting to login...";
                            echo "<script>setTimeout(function(){ window.location='login.php'; }, 2000);</script>";
                        } else {
                            $error = "Registration failed. Please try again.";
                        }
                    }
                }
            }
            ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
            
            <p class="auth-footer">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>
