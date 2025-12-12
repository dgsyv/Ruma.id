<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Ruma.id</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
   <div class="gambar">
        <div class="wrapper login">
            <div class="container">
                <div class="col-left">
                    <div class="login-text">
                        <h2>HI,</h2>
                        <p>Sudah punya akun?<br></p>
                        <a href="login.php" class="btn">Login</a>
                    </div>
                </div>

                <div class="col-right">
                    <div class="login-form">
                        <h2>Register</h2>
                        <form action="register-proses.php" method="POST">
                            <p>
                                <label>Email<span>*</span></label>
                                <input type="text" placeholder="Email" name="Email" required>
                            </p>
                            <p>
                                <label>Username<span>*</span></label>
                                <input type="text" placeholder="Username" name="Username" required>
                            </p>
                            <p>
                                <label>Password<span>*</span></label>
                                <input type="password" placeholder="Password" name="pass" required>
                            </p>

                            <p>
                                <input type="submit" name="submit" value="Register">
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>