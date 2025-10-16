<?php
// Kết nối MySQL
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");

// Kiểm tra kết nối
if (!$link) {
    die("❌ Không thể kết nối đến CSDL MySQL: " . mysqli_connect_error());
}

// Truy vấn danh sách phòng ban
$sql_pb = "SELECT IDPB, Tenpb, Mota FROM phongban";
$result_pb = mysqli_query($link, $sql_pb);

// Kiểm tra kết quả truy vấn
if (!$result_pb) {
    die("❌ Lỗi truy vấn bảng phòng ban: " . mysqli_error($link));
}

// Xuất tiêu đề trang
echo '<h2 style="text-align:center; color:darkblue;">DANH SÁCH PHÒNG BAN</h2>';

// Kiểm tra có dữ liệu hay không
if (mysqli_num_rows($result_pb) > 0) {
    echo "<table border='1' width='80%' align='center' cellpadding='8' cellspacing='0'>
            <tr style='background-color:#d0e4f5; text-align:center;'>
                <th>IDPB</th>
                <th>Tên phòng ban</th>
                <th>Mô tả</th>
                <th>Xem thông tin</th>
            </tr>";

    // Duyệt từng phòng ban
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

// Giải phóng bộ nhớ và đóng kết nối
mysqli_free_result($result_pb);
mysqli_close($link);
?>
