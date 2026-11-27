<?php
    $act = isset($_GET['act']) ? $_GET['act'] : 'bangluong';

    // 1. HIỆN FORM NẾU CHỌN CẬP NHẬT HOẶC TÌM KIẾM
    if($act == "capnhat"){
        echo '<h3>CẬP NHẬT LƯƠNG & THƯỞNG</h3>
              <form action="" method="post">
                  Mã NV: <input type="text" name="manv" required><br><br>
                  Lương cơ bản mới: <input type="number" name="luongcoban" required><br><br>
                  Tiền thưởng mới: <input type="number" name="thuong" required><br><br>
                  <button type="submit">Cập nhật lương</button>
              </form><br>';
    }
    elseif($act == "tim"){
        echo '<h3>TÌM KIẾM LƯƠNG NHÂN VIÊN</h3>
              <form action="" method="post">
                  Nhập mã hoặc tên NV: <input type="text" name="tukhoa" required>
                  <button type="submit">Tìm kiếm</button>
              </form><br>';
    } else {
        echo "<h3>BẢNG LƯƠNG & TIỀN THƯỞNG NHÂN VIÊN</h3>";
    }

    // 2. XỬ LÝ SQL KHI BẤM NÚT SUBMIT
    $sql_luong = "SELECT *, (luongcoban + thuong) AS thuclinh FROM nhanvien";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if($act == "capnhat"){
            $sql = "UPDATE nhanvien SET luongcoban='{$_POST['luongcoban']}', thuong='{$_POST['thuong']}' WHERE manv='{$_POST['manv']}'";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0) echo "<b>Cập nhật lương thành công!</b><br>";
            else echo "<b>Cập nhật thất bại!</b><br>";
        }
        elseif($act == "tim"){
            $tk = $_POST['tukhoa'];
            $sql_luong = "SELECT *, (luongcoban + thuong) AS thuclinh FROM nhanvien WHERE manv LIKE '%$tk%' OR hoten LIKE '%$tk%'";
        }
    }

    // 3. IN BẢNG LƯƠNG VÀ TÍNH TỔNG
    $result = mysqli_query($conn, $sql_luong);
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1'>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Đơn vị</th>
                    <th>Lương cơ bản</th>
                    <th>Thưởng</th>
                    <th>Thực lĩnh</th>
                </tr>";
        $tongluong = 0; 
        $tongthuong = 0;
        while($row = mysqli_fetch_array($result)){
            $tongluong += $row['thuclinh'];
            $tongthuong += $row['thuong'];
            echo "<tr>
                    <td>{$row['manv']}</td>
                    <td>{$row['hoten']}</td>
                    <td>{$row['madv']}</td>
                    <td>{$row['luongcoban']}</td>
                    <td>{$row['thuong']}</td>
                    <td><b>{$row['thuclinh']}</b></td>
                  </tr>";
        }
        echo "</table><br>";

        if($act == "tinhthuong") echo "Tổng tiền thưởng toàn trường: <b>$tongthuong VNĐ</b>";
        elseif($act == "tinhluong") echo "Tổng quỹ lương thực lĩnh toàn trường: <b>$tongluong VNĐ</b>";
        else echo "Tổng tiền thưởng: <b>$tongthuong VNĐ</b> | Tổng quỹ lương thực lĩnh: <b>$tongluong VNĐ</b>";
    } else {
        echo "Không tìm thấy dữ liệu lương!";
    }
?>