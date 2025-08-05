<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
     $password = trim($_POST['password']);
}?>

<?php 

$errors = [];
if (empty($_POST ['email'])) {
  $errors [] = "l'email est obligatoire";
}
 
if (empty($_POST ['password'])) {
  $errors [] = "le mot de passe est obligatoire";
}    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Créer un compte sur Find My Dream Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-container {
            background: white;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        h1 {
            margin-bottom: 25px;
            color: #2980b9;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input[type="email"], input[type="password"] {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 12px;
            font-size: 1em;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #216191;
        }
        .login-link {
            margin-top: 20px;
            font-size: 0.9em;
        }
        .login-link a {
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- soumission du formulaire avec la methode POST 
        <form action="traitement_register.php" method="post">  -->
            <input type="email" name="email" placeholder="Email" required autofocus>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <input type="password" name="password_confirm" placeholder="Confirmez le mot de passe" required>
            <button type="submit">S’inscrire</button>
        </form>
        <div class="login-link">
            Déjà inscrit ? <a href="login.php">Connectez-vous</a>
        </div>
    </div>
</body>
</html>
