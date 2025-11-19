<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "maggie_users");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ------------------ SIGNUP PROCESS ------------------
if (isset($_POST['signup'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, password) 
            VALUES ('$fullname', '$email', '$password')";

    if ($conn->query($sql)) {
        echo "<script>alert('Signup Successful! Please Login.');</script>";
    } else {
        echo "<script>alert('Email already exists! Try Login.');</script>";
    }
}

// ------------------ LOGIN PROCESS ------------------
if (isset($_POST['login'])) {
    $email = $_POST['login_email'];
    $password = $_POST['login_password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['user_email'] = $row['email'];
            
            // Redirect to main page with email parameter for avatar
            echo "<script>
                localStorage.setItem('userEmail', '" . $row['email'] . "');
                window.location.href = 'index.php?loggedin=true&email=" . urlencode($row['email']) . "';
            </script>";
            exit();
        } else {
            echo "<script>alert('Incorrect Password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maggie Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="login.css">

</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>Kevlo Pote Maggi & Snacks</h1>
            <p>2-Minute Noodles</p>
        </div>
        
        <!-- Login Form -->
        <div class="form-box" id="login-form">
            <h2 class="form-title">Welcome Back</h2>
            <p class="form-subtitle">Sign in to your account</p>
            
            <div class="social-login">
                <div class="social-btn fb">
                    <i class="fab fa-facebook-f"></i>
                </div>
                <div class="social-btn google">
                    <i class="fab fa-google"></i>
                </div>
                <div class="social-btn twitter">
                    <i class="fab fa-twitter"></i>
                </div>
            </div>
            
            <div class="divider">
                <span>OR</span>
            </div>
            
            <form method="POST" action="">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="login_email" placeholder="Username or Email" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="login_password" placeholder="Password" required>
                </div>

                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="#" class="forgot">Forgot Password?</a>
                </div>

                <button type="submit" name="login" class="btn">Login</button>
            </form>

            <div class="toggle-form">
                Don't have an account? <a href="#" id="show-signup">Sign Up</a>
            </div>
        </div>
        
        <!-- Signup Form -->
        <div class="form-box" id="signup-form" style="display: none;">
            <h2 class="form-title">Create Account</h2>
            <p class="form-subtitle">Sign up for a new Maggie account</p>
            
            <div class="social-login">
                <div class="social-btn fb">
                    <i class="fab fa-facebook-f"></i>
                </div>
                <div class="social-btn google">
                    <i class="fab fa-google"></i>
                </div>
                <div class="social-btn twitter">
                    <i class="fab fa-twitter"></i>
                </div>
            </div>
            
            <div class="divider">
                <span>OR</span>
            </div>
            
            <form method="POST" action="">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>

                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox" required> I agree to the Terms & Conditions
                    </label>
                </div>

                <button type="submit" name="signup" class="btn">Sign Up</button>
            </form>
            
            <div class="toggle-form">
                Already have an account? <a href="#" id="show-login">Login</a>
            </div>
        </div>
        
        <div class="maggie-features">
            <div class="feature">
                <i class="fas fa-bolt"></i>
                <p>2-Minute Prep</p>
            </div>
            <div class="feature">
                <i class="fas fa-utensils"></i>
                <p>Tasty Recipes</p>
            </div>
            <div class="feature">
                <i class="fas fa-award"></i>
                <p>Quality Taste</p>
            </div>
        </div>
    </div>

    <script>
        // Toggle between login and signup forms
        document.getElementById('show-signup').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('signup-form').style.display = 'block';
        });
        
        document.getElementById('show-login').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('signup-form').style.display = 'none';
            document.getElementById('login-form').style.display = 'block';
        });

        // Add focus effects to input fields
        document.querySelectorAll('.input-group input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('i').style.color = '#E30613';
            });
            
            input.addEventListener('blur', function() {
                if(this.value === '') {
                    this.parentElement.querySelector('i').style.color = '#999';
                }
            });
        });

        // Password confirmation validation
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
        
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                if (passwordInput.value !== this.value) {
                    this.style.borderColor = '#E30613';
                } else {
                    this.style.borderColor = '#FFD700';
                }
            });
        }
    </script>
</body>
</html>