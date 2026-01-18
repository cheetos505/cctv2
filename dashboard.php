<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

include "config/db.php";

// ป้องกัน undefined
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Admin";
$role     = isset($_SESSION['role']) ? strtoupper($_SESSION['role']) : "ADMIN";

// นับจำนวนกล้อง
$count = $conn->query("SELECT COUNT(*) AS total FROM cameras");
$totalCams = $count ? $count->fetch_assoc()['total'] : 0;

// นับ log ล่าสุด
$logs = $conn->query("SELECT COUNT(*) AS total FROM login_logs");
$totalLogs = $logs ? $logs->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>CCTV Dashboard</title>
<link rel="stylesheet" href="assets/style.css">

<style>
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 20px;
}

.stat-box {
    background: rgba(0,0,0,0.6);
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0,255,255,0.2);
}

.stat-box h1 {
    margin: 0;
    font-size: 40px;
    color: #22c55e;
}

.badge {
    background: #22c55e;
    color: black;
    padding: 4px 10px;
    border-radius: 10px;
    font-size: 12px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>CCTV PANEL ST2525 Security</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="cameras.php">Cameras</a>
    <a href="stream.php">Live View</a>
    <a href="logs.php">Logs</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="card">
        <h1>
            Welcome, <?= htmlspecialchars($username) ?>
            <span class="badge"><?= $role ?></span> 👋
        </h1>
        <p>ระบบควบคุมกล้อง CCTV แบบเรียลไทม์</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <p>📷 กล้องทั้งหมด</p>
            <h1><?= $totalCams ?></h1>
        </div>

        <div class="stat-box">
            <p>📋 Login Logs</p>
            <h1><?= $totalLogs ?></h1>
        </div>

        <div class="stat-box">
            <p>🟢 Server Status</p>
            <h1>ONLINE</h1>
        </div>
    </div>

</div>

</body>
</html>
