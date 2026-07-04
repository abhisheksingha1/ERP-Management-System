<?php
session_start();

$data = mysqli_connect("127.0.0.1", "root", "", "schoolproject", 3307);

if ($data === false) {
    die("Connection error");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username='$name' AND password='$pass'";
    $result = mysqli_query($data, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $name;
        $_SESSION['usertype'] = $row['usertype'];

        if ($row['usertype'] == "student") {
            header("location:studenthome.php");
            exit();
        } elseif ($row['usertype'] == "admin") {
            header("location:adminhome.php");
            exit();
        }

    } else {

        $_SESSION['loginMessage'] = "Username or password do not match";
        header("location:login.php");
        exit();
    }
}
?>
