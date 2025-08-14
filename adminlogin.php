<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourism - Login</title>
    <link rel="stylesheet" href="adminlogin.css">
    <script src="https://kit.fontawesome.com/1df975707c.js" crossorigin="anonymous"></script>
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo"><span>T</span>ravel</a>
        <span style="font-weight: 900; font-size: 17px; color: orange;">Admin</span>
        <nav class="navbar">
            <a href="index.php"><i class="fa-solid fa-house"></i> home</a>
            <a href="#"><i class="fa-solid fa-suitcase-rolling"></i> packages</a>
        </nav>
    </header>
    <section class="forms-container">
        <div id="msg"></div>
        <form method="post" id="signup-form">
            <h1 style="text-align: center; margin-bottom: 30px;">Sign Up</h1>
            <div class="input-container" id="email-input-container">
                <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                <input type="email" name="email" id="email" placeholder="Email ID" required>
            </div>
            <div class="input-container" id="password-input-container">
                <span class="icon"><ion-icon name="key-outline"></ion-icon></span>
                <input type="password" name="set-password" id="set-password" placeholder="Password" required>
            </div>

            <div class="input-container" id="repeat-password-input-container">
                <span class="icon"><ion-icon name="key-outline"></ion-icon></span>
                <input type="password" name="repeat-password" id="repeat-password" placeholder="Repeat Password" required>
            </div>
            <input type="submit" text="Submit" id="submit-btn" style="width: 100px; padding: 5px 20px; background-color: orange; font-weight: 600; border-radius: 80px;" name="submit-signup-admin">                              
        </form>

        <form method="post" id="login-form">
            <h3 style="text-align: center;">Login</h3>
            <div class="input-container">
                <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                <input type="email" name="loginemail" placeholder="enter your email">
            </div>
            <div class="input-container">
                <span class="icon"><ion-icon name="key-outline"></ion-icon></span>
                <input type="password" name="loginpassword" placeholder="enter your password">
            </div>
            <input type="submit" value="Login" id="login-btn" name="submit-admin-creds" style="width: 100px; padding: 5px 20px; background-color: orange; font-weight: 600; border-radius: 80px;">
            <div style="display: flex; gap: 10px; justify-content: start; align-items: center;">
                <input type="checkbox" id="remember">
                <label for="remember">Remember me</label>
            </div>
            <p>Forgot password? <a href="#">Click here</a></p>
        </form>

        <div id="btnGrp">
            <button id="btn1">Sign Up</button>
            <button id="btn2">Sign In</button>
        </div>
    </section>
    <script>
        let btn1 = document.getElementById("btn1");
        let btn2 = document.getElementById("btn2");

        let sign_up = document.getElementById("signup-form");
        let login = document.getElementById("login-form");

        btn1.addEventListener("click", function() {
            btn1.style.backgroundColor = "orange";
            btn2.style.backgroundColor = "white";
            btn1.style.color = "white";
            btn2.style.color = "black";

            sign_up.style.display = "flex";
            login.style.display = "none";
        });

        btn2.addEventListener("click", function() {
            btn2.style.backgroundColor = "orange";
            btn1.style.backgroundColor = "white";
            btn2.style.color = "white";
            btn1.style.color = "black";

            login.style.display = "flex";
            sign_up.style.display = "none";
        });
    </script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>

<?php
    function signUpAdmin() {
        $email = $_POST['email'];
        $setpassword = $_POST['set-password'];
        $repeatpassword = $_POST['repeat-password'];

        if ($setpassword != $repeatpassword) {
            echo "Please check your password!";
        }
        else {
            $con = new mysqli("localhost", "root", "", "tourism_management");
            if ($con->connect_error) {
                echo "Connection failed!";
                exit();
            }

            $stmt = $con->prepare("Insert Into Admin (email, password) values(?, ?)");
            $stmt->bind_param("ss", $email, $setpassword);
            $stmt->execute();
            $stmt->close();
            $con->close();
            header("Location: adminlogin.php");
        }
    }

    function adminAuth() {
        $emailID = $_POST['loginemail'];
        $login_password = $_POST['loginpassword'];

        $con = new mysqli("localhost", "root", "", "tourism_management");
        if($con->connect_error) {
            echo "Connection failed!";
            exit();
        }

        $sql = "Select * From admin";
        $result = $con->query($sql);
        $row = [];

        if ($result->num_rows > 0) {
            $row = $result->fetch_all(MYSQLI_ASSOC);
        }

        if(!empty($row)) {
            foreach ($row as $rows) {
                if (($rows['email'] == $emailID) && ($rows['password'] == $login_password)) {
                    ?>
                    <script>
                        let div = document.querySelector('#msg');
                        div.style.width = "50vh";
                        let p = document.createElement('p');
                        p.style.textAlign = "center";
                        p.style.padding = "5px 15px";
                        p.style.backgroundColor = "green";
                        p.style.color = "white";
                        p.style.borderRadius = "30px";
                        p.style.transition = "0.5s";
                        p.innerText = "Welcome! You are registered admin.";
                        div.appendChild(p);
                        setTimeout(function() {
                            p.style.height = "0px";
                            p.style.padding = "0px";
                        }, 7000);
                    </script>
                    <?php
                    exit();
                }
            }
            ?>
            <script>
                let div = document.querySelector('#msg');
                div.style.width = "50vh";
                let p = document.createElement('p');
                p.style.textAlign = "center";
                p.style.padding = "5px 15px";
                p.style.backgroundColor = "#990000";
                p.style.color = "white";
                p.style.borderRadius = "30px";
                p.style.transition = "0.5s";
                p.innerText = "Invalid credentials!";
                div.appendChild(p);
                setTimeout(function() {
                    p.style.height = "0px";
                    p.style.padding = "0px";
                }, 7000);
            </script>
            <?php
        }   
    }
?>

<?php
    if (array_key_exists('submit-signup-admin', $_POST)) {
        signUpAdmin();
    }

    if (array_key_exists('submit-admin-creds', $_POST)) {
        adminAuth();
    }
?>