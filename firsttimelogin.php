<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourism</title>
    <link rel="stylesheet" href="firsttimelogin.css">
</head>
<body>
    <header>
        <div id="menu-bar" ></div>
        <a href="index.php" class="logo"><span>T</span>ravel</a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>
    <section>
        <p>Registeration completed!</p>
        <form method="post" id="login-form">
            <h3>login to book your tour!</h3>
            <input type="email" class="box" name="emailID" placeholder="enter your email">
            <input type="password" class="box" name="login-password" placeholder="enter your password">
            <input type="submit" value="login now" id="submit-btn" name="submit-login-creds">
            <div style="display: flex; gap: 10px; justify-content: center; align-items: center;">
                <input type="checkbox" id="remember">
                <label for="remember" style="font-size: 15px;">Remember Me</label>
            </div>
            <p style="text-align: center; font-size: 14x;">Forgot password? <a href="#">Click Here</a></p>
        </form>
    </section>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>

<?php
    function loginAuth() {
        $emailID = $_POST['emailID'];
        $login_password = $_POST['login-password'];

        $con = new mysqli("localhost", "root", "", "tourism_management");
        if($con->connect_error) {
            echo "Connection failed!";
            exit();
        }

        $sql = "Select * From registered_users";
        $result = $con->query($sql);
        $row = [];

        if ($result->num_rows > 0) {
            $row = $result->fetch_all(MYSQLI_ASSOC);
        }

        if(!empty($row)) {
            foreach ($row as $rows) {
                if ($rows['email'] == $emailID && $rows['password'] == $login_password) {
                    echo "Welcome! You are registered user: ".$rows['email'];
                    exit();
                }
            }
            echo "Error!";
        }
    }
?>

<?php
    if (array_key_exists('submit-login-creds', $_POST)) {
        loginAuth();
    }
?>