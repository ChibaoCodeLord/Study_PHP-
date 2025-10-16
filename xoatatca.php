<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) die("❌ Không thể kết nối CSDL: " . mysqli_connect_error());

if (isset($_POST['delete_all'])) {
    if (!empty($_POST['ids'])) {
        $ids = $_POST['ids'];
        $ids_str = "'" . implode("','", $ids) . "'";
        $sql = "DELETE FROM nhanvien WHERE IDNV IN ($ids_str)";

        if (mysqli_query($link, $sql)) {
            echo "<p style='color:green; text-align:center;'>✅ Đã xóa các nhân viên được chọn!</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>❌ Lỗi khi xóa: " . mysqli_error($link) . "</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>⚠️ Chưa chọn nhân viên nào để xóa.</p>";
    }
}

// Hiển thị danh sách nhân viên
$result = mysqli_query($link, "SELECT IDNV, Hoten, Diachi, IDPB FROM nhanvien");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Xóa nhiều nhân viên</title>
</head>
<body>
<h2 style="text-align:center; color:darkred;">🧹 XÓA NHIỀU NHÂN VIÊN CÙNG LÚC</h2>

<form method="POST" style="width:80%; margin:auto;">
<table border="1" width="100%" cellpadding="8" cellspacing="0">
    <tr style="background-color:#d0e4f5; text-align:center;">
        <th>Chọn</th>
        <th>IDNV</th>
        <th>Họ tên</th>
        <th>Địa chỉ</th>
        <th>IDPB</th>
    </tr>

    <?php while ($row = mysqli_fetch_array($result)) { ?>
    <tr>
        <td align="center"><input type="checkbox" name="ids[]" value="<?= $row['IDNV'] ?>"></td>
        <td><?= $row['IDNV'] ?></td>
        <td><?= $row['Hoten'] ?></td>
        <td><?= $row['Diachi'] ?></td>
        <td><?= $row['IDPB'] ?></td>
    </tr>
    <?php } ?>
</table>
<br>
<div style="text-align:center;">
    <input type="submit" name="delete_all" value="Xóa các nhân viên được chọn">
</div>
</form>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($link);
?>
