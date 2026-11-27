<?php
    $act = isset($_GET['act']) ? $_GET['act'] : 'sua';

    // 1. HIỆN FORM THEO CHỨC NĂNG
    if($act == "sua"){
        echo '
            <h3>CẬP NHẬT THÔNG TIN KHÁCH HÀNG</h3>
            <form action="" method="post">
                Mã KH cần cập nhật: <input type="text" name="makh" required><br><br>
                Tên KH mới: <input type="text" name="tenkh" required><br><br>
                Năm sinh mới: <input type="number" name="namsinh"><br><br>
                Điện thoại mới: <input type="text" name="dienthoai"><br><br>
                Địa chỉ mới: <input type="text" name="diachi"><br><br>
                <button type="submit">Cập nhật</button>
            </form>
            <br>
        ';
    }
    else if($act == "xoa"){
        echo '
            <h3>XÓA KHÁCH HÀNG</h3>
            <form action="" method="post">
                Nhập mã KH cần xóa: <input type="text" name="makh" required>
                <button type="submit">Xóa khách hàng</button>
            </form>
            <br>
        ';
    }

    // 2. XỬ LÝ SQL KHI SUBMIT
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if($act == "sua"){
            $sql = "update khachhang set tenkh='{$_POST['tenkh']}', namsinh='{$_POST['namsinh']}', dienthoai='{$_POST['dienthoai']}', diachi='{$_POST['diachi']}' where makh='{$_POST['makh']}'";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0){
                echo "<b>Cập nhật thông tin khách hàng thành công!</b><br><br>";
            } else {
                echo "<b>Không tìm thấy mã khách hàng hoặc dữ liệu không đổi!</b><br><br>";
            }
        }
        else if($act == "xoa"){
            $sql = "delete from khachhang where makh='{$_POST['makh']}'";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0){
                echo "<b>Xóa khách hàng thành công!</b><br><br>";
            } else {
                echo "<b>Không tìm thấy mã KH cần xóa (hoặc KH đang có hóa đơn)!</b><br><br>";
            }
        }
    }

    // 3. IN DANH SÁCH KHÁCH HÀNG BÊN DƯỚI ĐỂ THEO DÕI
    $result = mysqli_query($conn, "select * from khachhang");
    if(mysqli_num_rows($result) > 0){
        echo "
            <table border='1'>
                <tr>
                    <th>Mã KH</th>
                    <th>Tên khách hàng</th>
                    <th>Năm sinh</th>
                    <th>Điện thoại</th>
                    <th>Địa chỉ</th>
                </tr>
        ";
        while($row = mysqli_fetch_array($result)){
            echo "
                <tr>
                    <td>{$row['makh']}</td>
                    <td>{$row['tenkh']}</td>
                    <td>{$row['namsinh']}</td>
                    <td>{$row['dienthoai']}</td>
                    <td>{$row['diachi']}</td>
                </tr>
            ";
        }
        echo "</table>";
    } else {
        echo "Chưa có dữ liệu khách hàng!";
    }
?>