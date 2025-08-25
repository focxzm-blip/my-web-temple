<?php  
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        echo "<script>
            localStorage.setItem('loggedIn', 'true');
            window.location.href = 'admin_dashboard.php';
        </script>";
    } else {
        $login_error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ເຂົ້າລະບົບLogin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Lao', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ff9a56 0%, #ffad56 25%, #c65102 50%, #874c1b 75%, #5c3317 100%);
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 140, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 165, 0, 0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
            50% { transform: translate(-50%, -50%) rotate(180deg); }
        }

        /* Floating Lotus Petals */
        .lotus-petal {
            position: absolute;
            width: 30px;
            height: 30px;
            background: rgba(255, 215, 0, 0.2);
            border-radius: 50% 0 50% 0;
            animation: lotus-float 15s infinite linear;
        }

        .lotus-petal:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .lotus-petal:nth-child(2) { top: 60%; left: 85%; animation-delay: 5s; }
        .lotus-petal:nth-child(3) { top: 80%; left: 20%; animation-delay: 10s; }

        @keyframes lotus-float {
            0% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid rgba(255, 215, 0, 0.3);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
            padding: 50px 40px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff9a56, #ffad56, #ff9a56);
            border-radius: 30px 30px 0 0;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 35px 70px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .temple-icon {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .temple-icon i {
            font-size: 4rem;
            background: linear-gradient(135deg, #ff9a56, #c65102);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: temple-glow 3s ease-in-out infinite alternate;
        }

        @keyframes temple-glow {
            0% { filter: drop-shadow(0 0 10px rgba(255, 154, 86, 0.3)); }
            100% { filter: drop-shadow(0 0 20px rgba(255, 154, 86, 0.6)); }
        }

        .login-header {
            font-size: 2rem;
            font-weight: 700;
            color: #5c3317;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #ff9a56, #ffad56);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: #5c3317;
            margin-bottom: 10px;
            display: block;
            font-size: 0.95rem;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #c65102;
            z-index: 2;
            font-size: 1.1rem;
        }

        .form-control {
            border: 2px solid rgba(255, 154, 86, 0.2);
            border-radius: 18px;
            padding: 15px 15px 15px 45px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            border-color: #ff9a56;
            box-shadow: 0 0 0 0.2rem rgba(255, 154, 86, 0.15);
            background: rgba(255, 255, 255, 1);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(92, 51, 23, 0.5);
            font-size: 0.9rem;
        }

        .btn-login {
            background: linear-gradient(135deg, #ff9a56 0%, #c65102 100%);
            color: white;
            font-weight: 600;
            padding: 15px 30px;
            border-radius: 18px;
            border: none;
            width: 100%;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255, 154, 86, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .forgot-password {
            text-align: center;
            margin-top: 30px;
        }

        .forgot-password a {
            color: #c65102;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .forgot-password a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 50%;
            background: #ff9a56;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover::after {
            width: 100%;
            left: 0;
        }

        .forgot-password a:hover {
            color: #ff9a56;
        }

        /* Loading Animation */
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 154, 86, 0.3);
            border-top: 5px solid #ff9a56;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-card {
                margin: 20px;
                padding: 40px 30px;
            }
            
            .login-header {
                font-size: 1.6rem;
            }
            
            .temple-icon i {
                font-size: 3rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 154, 86, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff9a56, #c65102);
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <!-- Floating Lotus Petals -->
    <div class="lotus-petal"></div>
    <div class="lotus-petal"></div>
    <div class="lotus-petal"></div>

    <!-- Loading Screen -->
    <div id="loading" class="loading">
        <div class="loading-spinner"></div>
    </div>

    <?php if (!empty($login_error)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'ຜິດພາດ!',
            text: 'ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ',
            confirmButtonText: 'ຕົກລົງ',
            background: 'rgba(255, 255, 255, 0.95)',
            backdrop: 'rgba(0, 0, 0, 0.4)',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'btn btn-warning rounded-3'
            }
        });
    </script>
    <?php endif; ?>

    <div class="login-container">
        <div class="login-card">
            <div class="temple-icon">
                <i class="fas fa-dharmachakra"></i>
            </div>
            
            <div class="login-header">ເຂົ້າສູ່ລະບົບAdminວັດ</div>

            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user me-2"></i>ຊື່ຜູ້ໃຊ້ ຫຼື ອີເມວ
                    </label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="login" class="form-control" 
                               placeholder="ປ້ອນຊື່ຜູ້ໃຊ້ ຫຼື Email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock me-2"></i>ລະຫັດຜ່ານ
                    </label>
                    <div class="input-group">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-control" 
                               placeholder="ປ້ອນລະຫັດຜ່ານ" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>ເຂົ້າລະບົບ
                </button>
            </form>

            <div class="forgot-password">
                <a href="#" onclick="showForgotPassword()">
                    <i class="fas fa-question-circle me-1"></i>ລືມລະຫັດຜ່ານ?
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add loading animation on form submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('loading').style.display = 'flex';
        });

        // Smooth animations on page load
        window.addEventListener('load', function() {
            const card = document.querySelector('.login-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });

        // Forgot password function
        function showForgotPassword() {
            Swal.fire({
                title: 'ລືມລະຫັດຜ່ານ?',
                text: 'ກະລຸນາຕິດຕໍ່ຜູ້ຄຸ້ມລະບົບຫຼັກເພື່ອຣີເຊັດລະຫັດຜ່ານ',
                icon: 'info',
                confirmButtonText: 'ເຂົ້າໃຈແລ້ວ',
                background: 'rgba(255, 255, 255, 0.95)',
                backdrop: 'rgba(0, 0, 0, 0.4)',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'btn btn-primary rounded-3'
                }
            });
        }

        // Add floating effect to input fields
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>