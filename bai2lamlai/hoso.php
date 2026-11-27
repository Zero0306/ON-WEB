<?php
    $act = isset($_GET['act']) ? $_GET['act'] : 'tim';

    // 1. HIỆN FORM THEO CHỨC NĂNG ĐANG CHỌN
    if($act == "them"){
        echo '<h3>THÊM HỒ SƠ NHÂN VIÊN</h3>
              <form action="" method="post">
                  Mã NV: <input type="text" name="manv" required><br><br>
                  Họ tên: <input type="text" name="hoten" required><br><br>
                  Ngày sinh: <input type="date" name="ngaysinh"><br><br>
                  Giới tính: <input type="text" name="gioitinh"><br><br>
                  Mã đơn vị: <input type="text" name="madv" placeholder="KTCN, SP, NNTS, KTL"><br><br>
                  Lương cơ bản: <input type="number" name="luongcoban" value="0"><br><br>
                  Thưởng: <input type="number" name="thuong" value="0"><br><br>
                  <button type="submit">Thêm mới</button>
              </form><br>';
    }
    elseif($act == "sua"){
        echo '<h3>SỬA HỒ SƠ NHÂN VIÊN</h3>
              <form action="" method="post">
                  Mã NV cần sửa: <input type="text" name="manv" required><br><br>
                  Họ tên mới: <input type="text" name="hoten" required><br><br>
                  Ngày sinh mới: <input type="date" name="ngaysinh"><br><br>
                  Giới tính mới: <input type="text" name="gioitinh"><br><br>
                  Mã đơn vị mới: <input type="text" name="madv"><br><br>
                  <button type="submit">Cập nhật</button>
              </form><br>';
    }
    elseif($act == "xoa"){
        echo '<h3>XÓA HỒ SƠ NHÂN VIÊN</h3>
              <form action="" method="post">
                  Nhập mã NV cần xóa: <input type="text" name="manv" required>
                  <button type="submit">Xóa</button>
              </form><br>';
    }
    elseif($act == "tim"){
        echo '<h3>XEM / TÌM KIẾM HỒ SƠ NHÂN VIÊN</h3>
              <form action="" method="post">
                  Nhập mã hoặc tên NV: <input type="text" name="tukhoa" required>
                  <button type="submit">Tìm kiếm</button>
              </form><br>';
    }

    // 2. XỬ LÝ SQL KHI BẤM NÚT SUBMIT
    $sql_hienthi = "SELECT * FROM nhanvien";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if($act == "them"){
            $sql = "INSERT INTO nhanvien VALUES ('{$_POST['manv']}', '{$_POST['hoten']}', '{$_POST['ngaysinh']}', '{$_POST['gioitinh']}', '{$_POST['madv']}', '{$_POST['luongcoban']}', '{$_POST['thuong']}')";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0) echo "<b>Thêm hồ sơ thành công!</b><br>";
            else echo "<b>Thêm thất bại (trùng mã NV hoặc sai mã ĐV)!</b><br>";
        }
        elseif($act == "sua"){
            $sql = "UPDATE nhanvien SET hoten='{$_POST['hoten']}', ngaysinh='{$_POST['ngaysinh']}', gioitinh='{$_POST['gioitinh']}', madv='{$_POST['madv']}' WHERE manv='{$_POST['manv']}'";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0) echo "<b>Cập nhật hồ sơ thành công!</b><br>";
            else echo "<b>Không tìm thấy mã NV hoặc dữ liệu không đổi!</b><br>";
        }
        elseif($act == "xoa"){
            $sql = "DELETE FROM nhanvien WHERE manv='{$_POST['manv']}'";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0) echo "<b>Xóa hồ sơ thành công!</b><br>";
            else echo "<b>Không tìm thấy mã NV cần xóa!</b><br>";
        }
        elseif($act == "tim"){
            $tk = $_POST['tukhoa'];
            $sql_hienthi = "SELECT * FROM nhanvien WHERE manv LIKE '%$tk%' OR hoten LIKE '%$tk%'";
        }
    }

    // 3. IN LẠI BẢNG DANH SÁCH BÊN DƯỚI
    $result = mysqli_query($conn, $sql_hienthi);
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
        echo "Không tìm thấy hồ sơ nhân viên!";
    }
?>