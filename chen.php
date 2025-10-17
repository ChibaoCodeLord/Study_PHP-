<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: dangnhap.php");
    exit();
}

$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) die("❌ Không thể kết nối CSDL: " . mysqli_connect_error());

// Lấy danh sách phòng ban để đổ vào select
$sql_pb = "SELECT IDPB, Tenpb FROM phongban";
$result_pb = mysqli_query($link, $sql_pb);

$message = "";
$alertColor = "red";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idnv = trim($_POST['IDNV']);
    $hoten = trim($_POST['Hoten']);
    $diachi = trim($_POST['Diachi']);
    $idpb = $_POST['IDPB'];

    if ($idnv == "" || $hoten == "" || $diachi == "" || $idpb == "") {
        $message = "⚠️ Vui lòng nhập đầy đủ thông tin.";
    } else {
        // Kiểm tra trùng IDNV
        $check_sql = "SELECT * FROM nhanvien WHERE IDNV = '$idnv'";
        $check_result = mysqli_query($link, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "❌ Mã nhân viên <b>$idnv</b> đã tồn tại!";
        } else {
            // Thêm nhân viên mới
            $sql_insert = "INSERT INTO nhanvien (IDNV, Hoten, Diachi, IDPB) 
                           VALUES ('$idnv', '$hoten', '$diachi', '$idpb')";
            if (mysqli_query($link, $sql_insert)) {
                $message = "✅ Thêm nhân viên mới thành công!";
                $alertColor = "green";
            } else {
                $message = "❌ Lỗi khi thêm nhân viên: " . mysqli_error($link);
            }
        }

        mysqli_free_result($check_result);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm nhân viên mới</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #eef2f3;
    }
    .container {
        width: 420px;
        margin: 60px auto;
        background-color: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 0 12px rgba(0,0,0,0.2);
    }
    h2 {
        text-align: center;
        color: darkblue;
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
        color: #333;
    }
    input[type=text], select {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input[type=submit], input[type=reset] {
        width: 48%;
        background-color: darkblue;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }
    input[type=reset] {
        background-color: gray;
    }
    input[type=submit]:hover {
        background-color: navy;
    }
    input[type=reset]:hover {
        background-color: #555;
    }
    .btn-group {
        display: flex;
        justify-content: space-between;
    }
    .message {
        text-align: center;
        color: <?php echo $alertColor; ?>;
        font-weight: bold;
        margin-top: 15px;
    }
    .back {
        text-align: center;
        margin-top: 15px;
    }
    .back a {
        color: darkblue;
        text-decoration: none;
        font-weight: bold;
    }
    .back a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>➕ THÊM NHÂN VIÊN MỚI</h2>
        <form method="POST">
            <label for="IDNV">Mã nhân viên:</label>
            <input type="text" name="IDNV" id="IDNV" required>

            <label for="Hoten">Họ tên:</label>
            <input type="text" name="Hoten" id="Hoten" required>

            <label for="Diachi">Địa chỉ:</label>
            <input type="text" name="Diachi" id="Diachi" required>

            <label for="IDPB">Phòng ban:</label>
            <select name="IDPB" id="IDPB" required>
                <option value="">-- Chọn phòng ban --</option>
                <?php
                while ($pb = mysqli_fetch_array($result_pb)) {
                    echo "<option value='{$pb['IDPB']}'>{$pb['IDPB']} - {$pb['Tenpb']}</option>";
                }
                ?>
            </select>

            <div class="btn-group">
                <input type="submit" value="Thêm mới">
                <input type="reset" value="Làm lại">
            </div>
        </form>

        <?php if ($message != "") echo "<p class='message'>$message</p>"; ?>

        <div class="back">
            <a href="xemthongtinpb.php">← Quay lại danh sách phòng ban</a>
        </div>
    </div>
</body>
</html>

<?php mysqli_close($link); ?>
