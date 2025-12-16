<?php

include 'config.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
   $check = $conn->query("SELECT id FROM users WHERE email='$email'");
 if($check->num_rows > 0){
        echo ("Email already registered!");
    } else {
        $sql = "INSERT INTO users (name, email, password)
                VALUES ('$name', '$email', '$password')";

        if($conn->query($sql)){
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Registration failed. Try again.";
        }
    }
}
?>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<h2>Register</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br>
     Telephone: <input type="telephone" name="telephone" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" name="register" value="Register">
    <p style="text-align:center; margin-top:15px;">
    Already have an account?
    <a href="login.php" style="color:#38bdf8; font-weight:bold;">
        Login here
    </a>
</p>

</form>

