<?php
session_start();
include "config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ป้องกัน SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    $ip = $_SERVER['REMOTE_ADDR'];

    if ($user = $result->fetch_assoc()) {

        // เช็ครหัสผ่าน
        if (password_verify($password, $user['password']) || md5($password) === $user['password']) {

            // Login ผ่าน
            $_SESSION['admin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Log success
            $log = $conn->prepare("INSERT INTO login_logs (username, ip_address, status) VALUES (?, ?, 'SUCCESS')");
            $log->bind_param("ss", $username, $ip);
            $log->execute();

            header("Location: dashboard.php");
            exit();

        } else {

            // Log fail (wrong password)
            $log = $conn->prepare("INSERT INTO login_logs (username, ip_address, status) VALUES (?, ?, 'FAIL')");
            $log->bind_param("ss", $username, $ip);
            $log->execute();

            echo "<script>alert('❌ รหัสผ่านไม่ถูกต้อง'); window.location='index.php';</script>";
            exit();
        }

    } else {

        // Log fail (no user)
        $log = $conn->prepare("INSERT INTO login_logs (username, ip_address, status) VALUES (?, ?, 'FAIL')");
        $log->bind_param("ss", $username, $ip);
        $log->execute();

        echo "<script>alert('❌ ไม่พบผู้ใช้นี้ในระบบ'); window.location='index.php';</script>";
        exit();
    }
}
?>
