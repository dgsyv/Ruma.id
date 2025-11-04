<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["user_name"];
    $password = $_POST["password"];

    // Login simulasi tanpa database
    if ($username == "admin" && $password == "12345") {
        $_SESSION["user"] = $username;
        echo "<script>alert('Login berhasil! Selamat datang $username'); window.location='dasboard.php';</script>";
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Ruma.id</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form method="post" id="loginForm">
  <div class="gambar">
    <div class="wrapper login">
      <div class="container">
        <div class="col-left">
          <div class="login-text">
            <h2>Welcome!</h2>
            <p>Buat akun baru!<br>GRATIS</p>
            <a href="register.php" class="btn">Register</a>
          </div>
        </div>
        <div class="col-right">
          <div class="login-form">
            <h2>Login</h2>
            <p>
              <label>Username<span>*</span></label>
              <input type="text" id="username" name="user_name" placeholder="Username" required>
            </p>
            <p>
              <label>Password<span>*</span></label>
              <input type="password" id="password" name="password" placeholder="Password" required>
            </p>
            <p>
              <input type="submit" id="loginBtn" value="Login">
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>




<script>
  // =============== EVENT 1: Submit Form + POPUP ALERT & CONFIRM ===============
  // const form = document.getElementById("loginForm");
  // form.addEventListener("submit", function(e) {
  //    e.preventDefault();
  //    const user = document.getElementById("username").value;
  //    const pass = document.getElementById("password").value;

  //    if (user === "" || pass === "") {
  //      alert("⚠️ Harap isi semua data login!");
  //      return;
  //    }

  //    // Popup konfirmasi sebelum login
  //    const konfirmasi = confirm(`Apakah Anda yakin ingin login sebagai ${user}?`);
  //   if (konfirmasi) {
  //     alert(`✅ Selamat datang di Ruma.id, ${user}!`);
  //   } else {
  //      alert("❌ Login dibatalkan.");
  //    }
  //  });

  // =============== EVENT 2: Hover pada Tombol Login ===============
  const loginBtn = document.getElementById("loginBtn");
  loginBtn.addEventListener("mouseover", function() {
    loginBtn.style.backgroundColor = "#fff";
    loginBtn.style.color = "white";
  });
  loginBtn.addEventListener("mouseout", function() {
    loginBtn.style.backgroundColor = "#1d4ed8";
  });

  // =============== EVENT 3: Fokus pada Input Username ===============
  const usernameField = document.getElementById("username");
  usernameField.addEventListener("focus", function() {
    usernameField.style.border = "2px solid #1d4ed8";
  });
  usernameField.addEventListener("blur", function() {
    usernameField.style.border = "1px solid #ccc";
  });
</script>

</body>
</html>
