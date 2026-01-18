<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}
include "config/db.php";

/* จำกัด Viewer */
$role = $_SESSION['role'] ?? 'viewer';

if($role == 'viewer'){
    die("⛔ Viewer ไม่สามารถแก้ไขกล้องได้");
}


/* ADD */
if(isset($_POST['add'])){
    $stmt = $conn->prepare("INSERT INTO cameras (name, stream_url) VALUES (?,?)");
    $stmt->bind_param("ss",$_POST['name'],$_POST['url']);
    $stmt->execute();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM cameras WHERE id=?");
    $stmt->bind_param("i",$id);
    if($stmt->execute()){
        header("Location: cameras.php");
        exit();
    }
}

$cam = $conn->query("SELECT * FROM cameras ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Cameras</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
<h2>CCTV PANEL ST2525 Security</h2>
<a href="dashboard.php"> Dashboard</a>
<a href="cameras.php"> Cameras</a>
<a href="stream.php"> Live View</a>
<a href="logs.php"> Logs</a>
<a href="logout.php"> Logout</a>
</div>

<div class="main">

<?php if($_SESSION['role'] == 'admin'){ ?>
<div class="card">
<h2>➕ เพิ่มกล้อง</h2>
<form method="post">
<input name="name" placeholder="ชื่อกล้อง" required>
<input name="url" placeholder="Stream URL" required>
<button name="add">เพิ่ม</button>
</form>
</div>
<?php } ?>

<div class="card">
<h2>📋 รายการกล้อง</h2>
<?php while($c = $cam->fetch_assoc()){ ?>
<div style="display:flex; justify-content:space-between; margin-bottom:10px;">
📷 <?= htmlspecialchars($c['name']) ?>
<?php if($_SESSION['role'] == 'admin'){ ?>
<a style="color:red" href="?delete=<?= $c['id'] ?>" onclick="return confirm('ลบกล้อง?')">🗑</a>
<?php } ?>
</div>
<?php } ?>
</div>

</div>
</body>
</html>
