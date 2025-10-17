<?php
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");
if (!$link) {
    die("❌ Không thể kết nối đến CSDL MySQL: " . mysqli_connect_error());
}

$sql_pb = "SELECT IDPB, Tenpb, Mota FROM phongban";
$result_pb = mysqli_query($link, $sql_pb);


if (!$result_pb) {
    die("❌ Lỗi truy vấn bảng phòng ban: " . mysqli_error($link));
}

echo '<h2 style="text-align:center; color:darkblue;">DANH SÁCH PHÒNG BAN</h2>';

if (mysqli_num_rows($result_pb) > 0) {
    echo "<table border='1' width='80%' align='center' cellpadding='8' cellspacing='0'>
            <tr style='background-color:#d0e4f5; text-align:center;'>
                <th>IDPB</th>
                <th>Tên phòng ban</th>
                <th>Mô tả</th>
                <th>Xem thông tin</th>
            </tr>";

    while ($pb = mysqli_fetch_array($result_pb)) {
        $idpb = $pb['IDPB'];
        echo "<tr>
                <td align='center'>{$pb['IDPB']}</td>
                <td>{$pb['Tenpb']}</td>
                <td>{$pb['Mota']}</td>
                <td align='center'>
                    <a href='XemthongtinNV.php?idpb=$idpb'>Xem nhân viên</a>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color:red; text-align:center;'>Không có dữ liệu phòng ban.</p>";
}


mysqli_free_result($result_pb);
mysqli_close($link);
?>
