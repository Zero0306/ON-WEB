<?php
    $act = isset($_GET['act']) ? $_GET['act'] : 'them';

    // 1. HIỆN FORM THEO CHỨC NĂNG
    if($act == "them"){
        echo '
            <h3>THÊM DỮ LIỆU HÓA ĐƠN</h3>
            <form action="" method="post">
                Mã hóa đơn: <input type="text" name="mahd" required><br><br>
                Mã khách hàng: <input type="text" name="makh" required><br><br>
                Mã hàng: <input type="text" name="mahang" required><br><br>
                Số lượng: <input type="number" name="soluong" value="1" required><br><br>
                Thành tiền: <input type="number" name="thanhtien" value="0" required><br><br>
                <button type="submit">Thêm hóa đơn</button>
            </form>
            <br>
        ';
    }
    else if($act == "tim"){
        echo '
            <h3>TÌM KIẾM KHÁCH HÀNG ĐÃ MUA HÀNG TRONG HÓA ĐƠN</h3>
            <form action="" method="post">
                Nhập mã khách hàng hoặc tên khách hàng: <input type="text" name="tukhoa" required>
                <button type="submit">Tìm kiếm</button>
            </form>
            <br>
        ';
    }

    // 2. XỬ LÝ SQL KHI SUBMIT
    $sql_hienthi = "select hoadon.*, khachhang.tenkh, hanghoa.tenhang 
                    from hoadon, khachhang, hanghoa 
                    where hoadon.makh = khachhang.makh and hoadon.mahang = hanghoa.mahang";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if($act == "them"){
            $sql = "insert into hoadon values ('{$_POST['mahd']}', '{$_POST['makh']}', '{$_POST['mahang']}', '{$_POST['soluong']}', '{$_POST['thanhtien']}')";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0){
                echo "<b>Thêm hóa đơn thành công!</b><br><br>";
            } else {
                echo "<b>Thêm thất bại (trùng mã HĐ hoặc sai mã KH / mã hàng)!</b><br><br>";
            }
        }
        else if($act == "tim"){
            $tk = $_POST['tukhoa'];
            $sql_hienthi = "select hoadon.*, khachhang.tenkh, hanghoa.tenhang 
                            from hoadon, khachhang, hanghoa 
                            where hoadon.makh = khachhang.makh and hoadon.mahang = hanghoa.mahang
                            and (hoadon.makh like '%$tk%' or khachhang.tenkh like '%$tk%')";
        }
    }

    // 3. IN BẢNG KẾT QUẢ HÓA ĐƠN
    $result = mysqli_query($conn, $sql_hienthi);
    if(mysqli_num_rows($result) > 0){
        echo "
            <table border='1'>
                <tr>
                    <th>Mã HĐ</th>
                    <th>Mã KH</th>
                    <th>Tên khách hàng</th>
                    <th>Mã hàng</th>
                    <th>Tên hàng</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
        ";
        while($row = mysqli_fetch_array($result)){
            echo "
                <tr>
                    <td>{$row['mahd']}</td>
                    <td>{$row['makh']}</td>
                    <td>{$row['tenkh']}</td>
                    <td>{$row['mahang']}</td>
                    <td>{$row['tenhang']}</td>
                    <td>{$row['soluong']}</td>
                    <td><b>{$row['thanhtien']}</b></td>
                </tr>
            ";
        }
        echo "</table>";
    } else {
        echo "Không tìm thấy hóa đơn mua hàng phù hợp!";
    }
?>