<?php
session_start();

// If already logged in → redirect to dashboard
if(isset($_SESSION['user'])){
    header('Location: dashboard.php');
    exit();
}

// Handle login form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    require_once 'config.php';
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $user;
        $_SESSION['idowner'] = $user['idowner']; // ← ADD THIS
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            background-color: #0a0b0f;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background-color: #0f1117;
            border: 1px solid #1a1d2e;
            border-radius: 16px;
            padding: 40px;
            width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            width: 150px;
    height: 150px;
    object-fit: contain;
        }

        .logo h1 {
            color: #ff8c00;
            font-size: 24px;
            font-weight: 800;
            margin-top:-30px;
        }

        .logo p {
            color: #3d4461;
            font-size: 13px;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background-color: #15171f;
            border: 1px solid #1a1d2e;
            border-radius: 8px;
            color: #e2e8f0;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #ff8c00;
        }

        button {
            width: 100%;
            padding: 13px;
            background-color: #ff8c00;
            color: #0a0b0f;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            background-color: #2a0a0a;
            border: 1px solid #ff4444;
            color: #ff4444;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">
            <img src="assets/logo.png" alt="NETTOCAR">
            <h1>NETTOCAR</h1>
            <p>Système de Gestion des Agences de Nettoyage</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" placeholder="Entrez votre nom d'utilisateur" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>