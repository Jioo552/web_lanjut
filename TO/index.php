<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: app/');
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    require_once "app/conf/config.php";
    
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $query = $conn->query("SELECT * FROM tb_users WHERE username='$username'");
    
    if ($query->num_rows == 1) {
        $data = $query->fetch_assoc();
        
        if (password_verify($password, $data['password'])) {
            // Simpan semua data user yang diperlukan di session
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['user_role'] = $data['role'];
            $_SESSION['user'] = $data['username'];
            $_SESSION['user_data'] = $data;

            header('Location: app/');
            exit;
        } else {
            $login_error = "wrong_password";
        }
    } else {
        $login_error = "user_not_found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZapHOMIES - Garden Login</title>
    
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
                    <img src="app/assets/img/logo.png" alt="Garden Store Logo">
                    <h2 class="garden-title">Garden Store</h2>
                    <p>Grow your virtual garden</p>
                </div>
                
                <div class="garden-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Plant Collection</h5>
                            <small>Discover unique plants</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Gardening Tools</h5>
                            <small>Best tools for your garden</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Community</h5>
                            <small>Join garden lovers</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7 garden-right">
                <div class="garden-tabs">
                    <div class="garden-tab active">Enter Garden</div>
                    <a href="register.php" class="garden-tab">New Gardener</a>
                </div>
                
                <form method="POST" action="" class="garden-form">
                    <div class="mb-3 input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" class="form-control" name="username" required placeholder="Gardener ID">
                    </div>
                    
                    <div class="mb-4 input-icon">
                        <i class="fas fa-key"></i>
                        <input type="password" class="form-control" id="passwordInput" name="password" required placeholder="Garden Key">
                        <span class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <a href="forgot-password.php" class="text-decoration-none">Lost key?</a>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-garden w-100 mb-3">
                        <i class="fas fa-door-open me-2"></i> Enter Garden
                    </button>
                    
                    <p class="text-center mb-0">New gardener? <a href="register.php" class="text-decoration-none fw-bold">Create account</a></p>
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
            
            passwordToggle.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordInput.type = 'password';
                    passwordToggle.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
            
            // Error handling
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            
            if (error) {
                let message = '';
                
                switch(error) {
                    case 'empty_fields':
                        message = 'Please enter your gardener ID and garden key';
                        break;
                    case 'empty_username':
                        message = 'Please enter your gardener ID';
                        break;
                    case 'empty_password':
                        message = 'Please enter your garden key';
                        break;
                    case 'wrong_password':
                        message = 'The garden key is incorrect';
                        break;
                    case 'user_not_found':
                        message = 'Gardener ID not found';
                        break;
                    case 'registration_success':
                        message = 'Account created! Please login';
                        break;
                }
                
                if (message) {
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-dismissible fade show';
                    alert.role = 'alert';
                    
                    if (error === 'registration_success') {
                        alert.className += ' alert-success';
                    } else {
                        alert.className += ' alert-danger';
                    }
                    
                    alert.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    
                    document.querySelector('.garden-form').prepend(alert);
                    
                    // Auto close success message after 3 seconds
                    if (error === 'registration_success') {
                        setTimeout(() => {
                            alert.classList.remove('show');
                        }, 3000);
                    }
                }
            }
        });
    </script>
</body>
</html>