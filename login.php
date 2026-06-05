<?php
session_start();
if(isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if(isset($_POST['login'])){
    include 'db.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $res  = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($res);
    
    if($user && $password == 'admin123'){
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit();
    } else {
        $error = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            background: white;
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
        }
        .brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 28px;
        }
        .brand h2 { font-size: 24px; font-weight: 700; color: #0f172a; }
        .brand p  { color: #64748b; font-size: 14px; margin: 4px 0 0; }
        .form-label { font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-control {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56,189,248,0.15);
        }
        .input-group .form-control { border-radius: 12px 0 0 12px; }
        .input-group .btn-eye {
            border: 1.5px solid #e2e8f0;
            border-left: none;
            border-radius: 0 12px 12px 0;
            background: #f8fafc;
            color: #64748b;
            padding: 0 16px;
        }
        .btn-login {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            color: white;
            border: none;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { opacity: 0.9; }
        .error-box {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #e11d48;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .hint-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 12px;
            color: #0369a1;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="login-box">
    <div class="brand">
        <div class="brand-icon">🏥</div>
        <h2>Medi<span style="color:#38bdf8;">Store</span></h2>
        <p>Inventory Management System</p>
    </div>

    <?php if($error): ?>
    <div class="error-box">
        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" 
                   placeholder="Enter username" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" class="form-control" 
                       id="passField" placeholder="Enter password" required>
                <button type="button" class="btn-eye" onclick="togglePass()">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>
        <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt me-2"></i> Login
        </button>
    </form>

    <div class="hint-box">
        <i class="fas fa-info-circle me-1"></i>
        Default: <strong>admin</strong> / <strong>admin123</strong>
    </div>
</div>

<script>
function togglePass(){
    const f = document.getElementById('passField');
    const i = document.getElementById('eyeIcon');
    if(f.type === 'password'){
        f.type = 'text';
        i.className = 'fas fa-eye-slash';
    } else {
        f.type = 'password';
        i.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>