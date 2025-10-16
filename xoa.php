<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) die("❌ Không thể kết nối CSDL: " . mysqli_connect_error());

if (isset($_POST['delete'])) {
    $idnv = $_POST['IDNV'];
    $sql = "DELETE FROM nhanvien WHERE IDNV='$idnv'";

    if (mysqli_query($link, $sql)) {
        echo "<p style='color:green; text-align:center;'>✅ Đã xóa nhân viên $idnv thành công!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Lỗi khi xóa: " . mysqli_error($link) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Xóa nhân viên</title>
</head>
<body>
<h2 style="text-align:center; color:darkred;">🗑️ XÓA NHÂN VIÊN</h2>

<form method="POST" style="width:50%; margin:auto;">
    <label>Nhập mã nhân viên cần xóa:</label><br>
    <input type="text" name="IDNV" required><br><br>

    <input type="submit" name="delete" value="Xóa nhân viên">
</form>
</body>
</html>
<?php mysqli_close($link); ?>
