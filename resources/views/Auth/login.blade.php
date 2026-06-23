<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Staff Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="logo-area">
            <img src="https://placeholder.com" alt="Logo">
        </div>
        
        <h2>Hotel Staff Login</h2>
        <p class="subtitle">Masuk ke sistem reservasi hotel</p>

        <form action="" method="POST">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@ppkd.com" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

        <p class="footer-text">Hanya untuk staf yang berwenang.</p>

        <?php
        if (isset($_POST['login'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($email == "admin@ppkd.com" && $password == "password123") {
                echo "<p style='color: #4cd137; text-align: center; margin-top: 15px;'>Login Successful!</p>";
            } else {
                echo "<p style='color: #e84118; text-align: center; margin-top: 15px;'>Invalid Credentials</p>";
            }
        }
        ?>
    </div>
</body>
</html>