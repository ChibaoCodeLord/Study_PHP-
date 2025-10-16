<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) die("❌ Không thể kết nối CSDL: " . mysqli_connect_error());

if (isset($_POST['update'])) {
    $idpb = $_POST['IDPB'];
    $tenpb = $_POST['Tenpb'];
    $mota = $_POST['Mota'];

    $sql = "UPDATE phongban SET Tenpb='$tenpb', Mota='$mota' WHERE IDPB='$idpb'";
    if (mysqli_query($link, $sql)) {
        echo "<p style='color:green; text-align:center;'>✅ Cập nhật thành công!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Lỗi cập nhật: " . mysqli_error($link) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Cập nhật phòng ban</title>
</head>
<body>
<h2 style="text-align:center; color:darkblue;">✏️ CẬP NHẬT PHÒNG BAN</h2>

<form method="POST" style="width:50%; margin:auto;">
    <label>Mã phòng ban (IDPB):</label><br>
    <input type="text" name="IDPB" required><br><br>

    <label>Tên phòng ban mới:</label><br>
    <input type="text" name="Tenpb" required><br><br>

    <label>Mô tả mới:</label><br>
    <input type="text" name="Mota" required><br><br>

    <input type="submit" name="update" value="Cập nhật">
    <input type="reset" value="Làm lại">
</form>
</body>
</html>
<?php mysqli_close($link); ?>
