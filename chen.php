<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) die("❌ Không thể kết nối CSDL: " . mysqli_connect_error());

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idnv = $_POST['IDNV'];
    $hoten = $_POST['Hoten'];
    $diachi = $_POST['Diachi'];
    $idpb = $_POST['IDPB'];

    $sql = "INSERT INTO nhanvien (IDNV, Hoten, Diachi, IDPB) VALUES ('$idnv', '$hoten', '$diachi', '$idpb')";
    if (mysqli_query($link, $sql)) {
        echo "<p style='color:green; text-align:center;'>✅ Thêm nhân viên thành công!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Lỗi thêm nhân viên: " . mysqli_error($link) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chèn nhân viên mới</title>
</head>
<body>
<h2 style="text-align:center; color:darkblue;">➕ THÊM NHÂN VIÊN MỚI</h2>

<form method="POST" style="width:50%; margin:auto;">
    <label>IDNV:</label><br>
    <input type="text" name="IDNV" required><br><br>

    <label>Họ tên:</label><br>
    <input type="text" name="Hoten" required><br><br>

    <label>Địa chỉ:</label><br>
    <input type="text" name="Diachi" required><br><br>

    <label>ID Phòng ban:</label><br>
    <input type="text" name="IDPB" required><br><br>

    <input type="submit" value="Thêm mới">
    <input type="reset" value="Làm lại">
</form>
</body>
</html>
<?php mysqli_close($link); ?>
