<?php
session_start();

$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) {
    die("❌ Không thể kết nối đến CSDL MySQL: " . mysqli_connect_error());
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username == "" || $password == "") {
        $error = "⚠️ Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    } else {
        // Truy vấn kiểm tra tài khoản
        $sql = "SELECT * FROM admin WHERE Username = '$username' AND Password = '$password'";
        $result = mysqli_query($link, $sql);

        if (mysqli_num_rows($result) == 1) {
            $_SESSION['admin'] = $username;
            header("Location: xemthongtinpb.php");
            exit();
        } else {
            $error = "❌ Sai tên đăng nhập hoặc mật khẩu.";
        }

        mysqli_free_result($result);
    }
}

mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
        }
        .login-box {
            width: 350px;
            margin: 80px auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px gray;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: darkblue;
        }
        input[type=text], input[type=password] {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            width: 100%;
            background-color: darkblue;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background-color: navy;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Đăng nhập</h2>
        <form method="POST" action="">
            <label for="username">Tên đăng nhập:</label>
            <input type="text" name="username" id="username" required>

            <label for="password">Mật khẩu:</label>
            <input type="password" name="password" id="password" required>

            <input type="submit" value="Đăng nhập">
        </form>
        <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>
