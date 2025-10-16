<?php
// Kết nối MySQL
$link = mysqli_connect("localhost", "root", "000000", "btcnw10_10_2025");

// Kiểm tra kết nối
if (!$link) {
    die("❌ Không thể kết nối đến CSDL MySQL: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm nhân viên</title>
    <style>
        body { font-family: Arial; background-color: #f8f9fa; }
        h2 { color: darkblue; text-align: center; }
        form {
            width: 50%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #d0e4f5;
        }
        .center {
            text-align: center;
        }
        .checkboxes {
    text-align: centert;
    width: 50%;
    margin: 0 auto;
}

    </style>
</head>
<body>

<h2>🔍 TÌM KIẾM NHÂN VIÊN</h2>

<form method="GET" action="">
    <div class="center">
        <label>Từ khóa tìm kiếm:</label><br>
        <input type="text" name="keyword" required style="width:80%; padding:5px;" placeholder="Nhập từ khóa...">
    </div>
    <br>
    <div class="checkboxes center">
        <label><input type="checkbox" name="criteria[]" value="IDNV">IDNV</label>
        <label><input type="checkbox" name="criteria[]" value="Hoten"> Họ tên</label>
        <label><input type="checkbox" name="criteria[]" value="Diachi"> Địa chỉ</label>
    </div>
    <br>
    <div class="center">
        <input type="submit" value="Tìm kiếm" style="padding: 8px 20px;">
        <input type="reset" value="Làm mới" style="padding: 8px 20px;">
    </div>
</form>

<?php
// Nếu người dùng nhấn tìm kiếm
if (isset($_GET['keyword']) && isset($_GET['criteria'])) {
    $keyword = trim($_GET['keyword']);
    $criteria = $_GET['criteria']; // Mảng chứa các tiêu chí tick chọn

    // Tạo câu truy vấn động
    $conditions = [];
    foreach ($criteria as $field) {
        $conditions[] = "$field LIKE '%$keyword%'";
    }

    $sql = "SELECT IDNV, Hoten, Diachi, IDPB FROM nhanvien WHERE " . implode(" OR ", $conditions);

    $result = mysqli_query($link, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<h3 class='center'>Kết quả tìm thấy:</h3>";
        echo "<table>
                <tr>
                    <th>IDNV</th>
                    <th>Họ tên</th>
                    <th>Địa chỉ</th>
                    <th>IDPB</th>
                </tr>";
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>
                    <td>{$row['IDNV']}</td>
                    <td>{$row['Hoten']}</td>
                    <td>{$row['Diachi']}</td>
                    <td>{$row['IDPB']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Không tìm thấy nhân viên phù hợp.</p>";
    }

    mysqli_free_result($result);
} elseif (isset($_GET['keyword'])) {
    echo "<p style='color:red; text-align:center;'>⚠️ Vui lòng chọn ít nhất một tiêu chí tìm kiếm.</p>";
}

// Đóng kết nối
mysqli_close($link);
?>

</body>
</html>
