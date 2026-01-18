<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}
include "config/db.php";

// วางฟังก์ชันตรงนี้ 👇
function checkCameraOnline($url, $timeout = 1)  {
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return false;
    }

    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($code >= 200 && $code < 400);
}


/* ======================
   FETCH CAMERAS
====================== */
$cam = $conn->query("SELECT * FROM cameras ORDER BY id DESC");
if(!$cam){
    die("SQL ERROR: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Live View</title>
<link rel="stylesheet" href="assets/style.css">

<style>
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.cam-box {
    background: rgba(0,0,0,0.6);
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,255,255,0.2);
}

.cam-box h3 {
    margin: 0 0 10px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.status {
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 8px;
}

.online {
    background: #22c55e;
    color: black;
}

.offline {
    background: #ef4444;
    color: white;
}

video, iframe {
    width: 100%;
    height: 200px;
    border-radius: 10px;
    background: black;
}
</style>
</head>
<script>
setInterval(() => {
    fetch('check_status.php');
    location.reload();
}, 15000); // ทุก 15 วินาที
</script>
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
        <h2>📡 Live Camera View</h2>

        <div class="grid">
        <?php while($c = $cam->fetch_assoc()): ?>
            <?php
                // สุ่มสถานะ (ภายหลังเปลี่ยนเป็นเช็คจริงได้)
            $online = ($c['status'] === 'online');
            ?>
            <div class="cam-box">
                <h3>
                    📷 <?= htmlspecialchars($c['name']) ?>
                    <span class="status <?= $online ? 'online' : 'offline' ?>">
                        <?= $online ? 'ONLINE' : 'OFFLINE' ?>
                    </span>
                </h3>

                <?php if(strpos($c['stream_url'], 'http') === 0): ?>
                    <iframe src="<?= htmlspecialchars($c['stream_url']) ?>" allowfullscreen></iframe>
                <?php else: ?>
                    <video controls autoplay muted>
                        <source src="<?= htmlspecialchars($c['stream_url']) ?>">
                    </video>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
        </div>

    </div>
</div>

</body>
</html>
