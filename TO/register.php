<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: member/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "app/conf/config.php";
    
    $nama = $conn->real_escape_string($_POST['nama']);
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($nama) || empty($username) || empty($email) || empty($password)) {
        $error = 'empty_fields';
    } elseif ($password !== $confirm_password) {
        $error = 'password_mismatch';
    } elseif (strlen($password) < 6) {
        $error = 'password_length';
    } else {
        $check = $conn->query("SELECT * FROM tb_users WHERE username = '$username' OR email = '$email'");
        if ($check->num_rows > 0) {
            $error = 'user_exists';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert = $conn->query("INSERT INTO tb_users 
                (nama, username, email, password, role) 
                VALUES ('$nama', '$username', '$email', '$hashed_password', 'customer')");
            
            if ($insert) {
                header('Location: index.php?error=registration_success');
                exit;
            } else {
                $error = 'registration_failed';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZapHOMIES - Garden Registration</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/logo-blue.ico" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #4CAF50;
            --secondary-green: #8BC34A;
            --light-green: #E8F5E9;
            --dark-green: #2E7D32;
        }
        
        body {
            background: linear-gradient(135deg, #f5fbf6, #e3f2e5);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .garden-card {
            max-width: 900px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin: 0 auto;
        }
        
        .garden-left {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            padding: 2rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .garden-left::before {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><path d="M0,20 Q25,0 50,20 Q75,0 100,20 Z" fill="white" opacity="0.1"/></svg>') bottom center no-repeat;
            background-size: 100% 100%;
        }
        
        .garden-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .garden-logo img {
            max-width: 100px;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
        }
        
        .garden-title {
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .garden-right {
            padding: 2.5rem;
            background: white;
        }
        
        .garden-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
            gap: 10px;
        }
        
        .garden-tab {
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .garden-tab.active {
            background: var(--primary-green);
            color: white;
        }
        
        .garden-form .form-control {
            border: 2px solid #e0f2e9;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .garden-form .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        }
        
        .btn-garden {
            background: var(--primary-green);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-garden:hover {
            background: var(--dark-green);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-green);
        }
        
        .input-icon input {
            padding-left: 45px;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
        
        .password-strength {
            height: 5px;
            background: #e0e0e0;
            border-radius: 5px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s;
        }
        
        .strength-weak {
            background: #ff5252;
        }
        
        .strength-medium {
            background: #ffb142;
        }
        
        .strength-strong {
            background: #2ed573;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .garden-left {
                padding: 1.5rem;
            }
            .garden-right {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="garden-card row g-0">
            <div class="col-lg-5 garden-left">
                <div class="garden-logo">
                    <img src="member/assets/img/logo.png" alt="Garden Store Logo">
                    <h2 class="garden-title">Garden Store</h2>
                    <p>Create your garden account</p>
                </div>
                
                <div class="garden-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Quick Setup</h5>
                            <small>Start in seconds</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Secure Account</h5>
                            <small>Your data is protected</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-gift"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Free Starter Pack</h5>
                            <small>Get free seeds</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7 garden-right">
                <div class="garden-tabs">
                    <a href="index.php" class="garden-tab">Enter Garden</a>
                    <div class="garden-tab active">New Gardener</div>
                </div>
                
                <form method="POST" action="" class="garden-form">
                    <div class="mb-3 input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" class="form-control" name="nama" required placeholder="Full Name">
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-id-card"></i>
                        <input type="text" class="form-control" name="username" required placeholder="Gardener ID">
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" class="form-control" name="email" required placeholder="Email">
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-key"></i>
                        <input type="password" class="form-control" id="passwordInput" name="password" required placeholder="Garden Key">
                        <span class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </span>
                        <div class="password-strength mt-2">
                            <div class="strength-meter" id="passwordStrength"></div>
                        </div>
                        <small class="form-text text-muted">At least 6 characters</small>
                    </div>
                    
                    <div class="mb-4 input-icon">
                        <i class="fas fa-key"></i>
                        <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required placeholder="Confirm Garden Key">
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            I agree to the <a href="#" class="text-decoration-underline">Garden Terms</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-garden w-100 mb-3">
                        <i class="fas fa-seedling me-2"></i> Join the Garden
                    </button>
                    
                    <p class="text-center mb-0">Already have an account? <a href="index.php" class="text-decoration-none fw-bold">Login</a></p>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle
            const passwordInput = document.getElementById('passwordInput');
            const passwordToggle = document.getElementById('passwordToggle');
            const confirmPassword = document.getElementById('confirmPassword');
            const strengthMeter = document.getElementById('passwordStrength');
            
            passwordToggle.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordInput.type = 'password';
                    passwordToggle.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
            
            // Password strength indicator
            function updatePasswordStrength() {
                const strength = calculatePasswordStrength(passwordInput.value);
                let width = 0;
                let className = '';
                
                if (passwordInput.value.length > 0) {
                    if (strength < 2) {
                        width = 33;
                        className = 'strength-weak';
                    } else if (strength < 4) {
                        width = 66;
                        className = 'strength-medium';
                    } else {
                        width = 100;
                        className = 'strength-strong';
                    }
                }
                
                strengthMeter.style.width = width + '%';
                strengthMeter.className = 'strength-meter ' + className;
            }
            
            function calculatePasswordStrength(password) {
                let strength = 0;
                
                // Length contributes to strength
                if (password.length >= 6) strength += 1;
                if (password.length >= 8) strength += 1;
                
                // Character diversity
                if (/[A-Z]/.test(password)) strength += 1;
                if (/[a-z]/.test(password)) strength += 1;
                if (/[0-9]/.test(password)) strength += 1;
                if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                
                return strength;
            }
            
            // Password validation
            function validatePassword() {
                if (passwordInput.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Garden keys do not match");
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }
            
            passwordInput.addEventListener('input', updatePasswordStrength);
            passwordInput.addEventListener('keyup', updatePasswordStrength);
            confirmPassword.addEventListener('keyup', validatePassword);
            
            // Error handling
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            
            if (error) {
                let message = '';
                let type = 'danger';
                
                switch(error) {
                    case 'empty_fields':
                        message = 'Please fill in all required fields';
                        break;
                    case 'password_mismatch':
                        message = 'Your garden keys do not match';
                        break;
                    case 'password_length':
                        message = 'Garden key must be at least 6 characters';
                        break;
                    case 'user_exists':
                        message = 'Gardener ID or email already exists';
                        break;
                    case 'registration_failed':
                        message = 'Registration failed, please try again';
                        break;
                }
                
                if (message) {
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-danger alert-dismissible fade show';
                    alert.role = 'alert';
                    alert.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    
                    document.querySelector('.garden-form').prepend(alert);
                }
            }
        });
    </script>
</body>
</html>
