<?php
    session_start();
    require_once("settings.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM logins WHERE username = '$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['username'] = $username;
            header("Location: profile.php");
            exit();
        } else {
            echo "Invalid Credentials 🚫";
        }
    }
    mysqli_close($conn);
?>