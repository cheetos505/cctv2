<?php
session_start();
if(!isset($_SESSION['admin']) || $_SESSION['role'] != 'admin'){
    die("Admins only");
}
include "config/db.php";

$logs = $conn->query("SELECT * FROM login_logs ORDER BY login_time DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Logs</title>
<link rel="stylesheet" href="assets/style.css">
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
<h2>Logs</h2>
<table width="100%">
<tr><th>User</th><th>IP</th><th>Status</th><th>Time</th></tr>

<?php while($l = $logs->fetch_assoc()){ ?>
<tr>
<td><?= $l['username'] ?></td>
<td><?= $l['ip_address'] ?></td>
<td style="color:<?= $l['status']=='SUCCESS'?'lime':'red' ?>">
<?= $l['status'] ?>
</td>
<td><?= $l['login_time'] ?></td>
</tr>
<?php } ?>

</table>
</div>
</div>

</body>
</html>
