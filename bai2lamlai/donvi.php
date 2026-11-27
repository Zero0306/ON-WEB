<?php
    if(isset($_GET['madv'])){
        $madv = $_GET['madv'];
        echo "<h3>DANH SÁCH NHÂN VIÊN THUỘC ĐƠN VỊ: $madv</h3>";
        $sql = "SELECT * FROM nhanvien WHERE madv = '$madv'";
    } else {
        echo "<h3>DANH SÁCH NHÂN VIÊN TOÀN TRƯỜNG</h3>";
        $sql = "SELECT * FROM nhanvien";
    }

    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1'>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Ngày sinh</th>
                    <th>Giới tính</th>
                    <th>Mã ĐV</th>
                </tr>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>
                    <td>{$row['manv']}</td>
                    <td>{$row['hoten']}</td>
                    <td>{$row['ngaysinh']}</td>
                    <td>{$row['gioitinh']}</td>
                    <td>{$row['madv']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "Không có dữ liệu nhân viên!";
    }
?>