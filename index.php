<!DOCTYPE html>
<html>
<head>
<title>CCTV Login</title>
<style>
body {
    background: linear-gradient(135deg,#020617,#0f172a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family: Arial;
    color:white;
}
.card {
    background:#020617;
    padding:30px;
    border-radius:15px;
    width:300px;
    box-shadow:0 0 20px #0ea5e9;
}
input, button {
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:8px;
    border:none;
}
button {
    background:#0ea5e9;
    color:white;
    cursor:pointer;
}
.toggle {
    cursor:pointer;
    color:#38bdf8;
    text-align:right;
    font-size:12px;
}
</style>
</head>
<body>

<div class="card">
<h2>🔐 CCTV Login</h2>

<form action="login.php" method="post">
<input name="username" placeholder="Username" required>
<input id="pass" type="password" name="password" placeholder="Password" required>

<div class="toggle" onclick="togglePass()">👁 ดูรหัสผ่าน</div>

<button>Login</button>
</form>
</div>

<script>
function togglePass(){
    let p = document.getElementById("pass");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
