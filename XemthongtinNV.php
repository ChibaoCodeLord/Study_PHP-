<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");

if (!$link) {
    die("❌ Không thể kết nối đến CSDL MySQL: " . mysqli_connect_error());
}

if (!isset($_GET['idpb'])) {
    die("<p style='color:red; text-align:center;'>⚠️ Không có mã phòng ban được chọn!</p>");
}

$idpb = $_GET['idpb'];

$sql_pb = "SELECT Tenpb, Mota FROM phongban WHERE IDPB = '$idpb'";
$result_pb = mysqli_query($link, $sql_pb);

if (mysqli_num_rows($result_pb) == 0) {
    die("<p style='color:red; text-align:center;'>❌ Không tìm thấy phòng ban có mã $idpb!</p>");
}

$pb = mysqli_fetch_array($result_pb);
$tenpb = $pb['Tenpb'];
$mota = $pb['Mota'];

echo "<h2 style='text-align:center; color:darkblue;'>DANH SÁCH NHÂN VIÊN - PHÒNG BAN: $tenpb</h2>";

$sql_nv = "SELECT IDNV, Hoten, Diachi FROM nhanvien WHERE IDPB = '$idpb'";
$result_nv = mysqli_query($link, $sql_nv);

if (mysqli_num_rows($result_nv) > 0) {
    echo "<table border='1' width='80%' align='center' cellpadding='8' cellspacing='0'>
            <tr style='background-color:#d0e4f5; text-align:center;'>
                <th>IDNV</th>
                <th>Họ tên</th>
                <th>Địa chỉ</th>
            </tr>";

    while ($nv = mysqli_fetch_array($result_nv)) {
        echo "<tr>
                <td align='center'>{$nv['IDNV']}</td>
                <td>{$nv['Hoten']}</td>
                <td>{$nv['Diachi']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color:red; text-align:center;'>Không có nhân viên nào trong phòng ban này.</p>";
}

mysqli_free_result($result_nv);
mysqli_free_result($result_pb);
mysqli_close($link);
?>
