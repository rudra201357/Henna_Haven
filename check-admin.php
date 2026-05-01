<?php
include('db.php');
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST') {
if (isset($_POST['password']) && isset($_POST['username'])) {
    $username = strtolower(trim($_POST['username']));
    $pass = trim($_POST['password']);
    $sql = "SELECT * FROM `admin` WHERE `email` = '$username' or `mobile` = '$username' AND `password` = '$pass'";
    $stmt = $pdo->query($sql);
    if ($stmt->rowCount() > 0) {
        $_SESSION['logged_in'] = true;
        $_SESSION['admin_id'] = $stmt->fetch(PDO::FETCH_ASSOC)['admin_id'];
        header('Location: admin.php');
    } else {
        echo "Invalid username or password.";
    }
}
}

?>