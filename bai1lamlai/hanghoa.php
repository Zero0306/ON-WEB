<?php
    $act = isset($_GET['act']) ? $_GET['act'] : 'lietke';

    // CHỨC NĂNG 1: THÊM HÀNG HÓA (InsertHanghoa)
    if($act == "them"){
        echo '
            <h3>THÊM DỮ LIỆU HÀNG HÓA</h3>
            <form action="" method="post">
                Mã hàng: <input type="text" name="mahang" required><br><br>
                Tên hàng: <input type="text" name="tenhang" required><br><br>
                Mã nhà sản xuất: <input type="text" name="mansx" placeholder="DE, LE, AS..."><br><br>
                Năm sản xuất: <input type="number" name="namsx" value="2020"><br><br>
                Giá bán: <input type="number" name="gia" value="0"><br><br>
                <button type="submit">Thêm hàng hóa</button>
            </form>
            <br>
        ';

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $sql = "insert into hanghoa values ('{$_POST['mahang']}', '{$_POST['tenhang']}', '{$_POST['mansx']}', '{$_POST['namsx']}', '{$_POST['gia']}')";
            mysqli_query($conn, $sql);
            if(mysqli_affected_rows($conn) > 0){
                echo "<b>Thêm hàng hóa thành công!</b><br><br>";
            } else {
                echo "<b>Thêm thất bại (trùng mã hàng hoặc sai mã NSX)!</b><br><br>";
            }
        }

        // Hiện danh sách hàng hóa ngay bên dưới
        $result = mysqli_query($conn, "select * from hanghoa");
        if(mysqli_num_rows($result) > 0){
            echo "
                <table border='1'>
                    <tr>
                        <th>Mã hàng</th>
                        <th>Tên hàng</th>
                        <th>Mã NSX</th>
                        <th>Năm SX</th>
                        <th>Giá</th>
                    </tr>
            ";
            while($row = mysqli_fetch_array($result)){
                echo "
                    <tr>
                        <td>{$row['mahang']}</td>
                        <td>{$row['tenhang']}</td>
                        <td>{$row['mansx']}</td>
                        <td>{$row['namsx']}</td>
                        <td>{$row['gia']}</td>
                    </tr>
                ";
            }
            echo "</table>";
        }
    }

    // CHỨC NĂNG 2: LIỆT KÊ DỮ LIỆU THEO YÊU CẦU (Hình 7.3 & Hình 7.4)
    else if($act == "lietke"){
        $bang = isset($_POST['bang']) ? $_POST['bang'] : 'hanghoa';
        echo '
            <h3>NHẬP DỮ LIỆU CẦN LIỆT KÊ</h3>
            <form action="" method="post">
                Chọn dữ liệu:
                <select name="bang">
                    <option value="hanghoa" ' . ($bang == 'hanghoa' ? 'selected' : '') . '>Hàng hóa</option>
                    <option value="khachhang" ' . ($bang == 'khachhang' ? 'selected' : '') . '>Khách hàng</option>
                    <option value="nhasanxuat" ' . ($bang == 'nhasanxuat' ? 'selected' : '') . '>Nhà sản xuất</option>
                    <option value="hoadon" ' . ($bang == 'hoadon' ? 'selected' : '') . '>Hóa đơn</option>
                </select>
                <button type="submit">In dữ liệu</button>
            </form>
            <br>
        ';

        if($bang == "hanghoa"){
            $result = mysqli_query($conn, "select * from hanghoa");
            $tong = mysqli_num_rows($result);
            echo "<h3>DANH SÁCH HÀNG HÓA</h3>";
            echo "
                <table border='1'>
                    <tr>
                        <th>Mã hàng</th>
                        <th>Tên hàng</th>
                        <th>mansx</th>
                        <th>namsx</th>
                        <th>gia</th>
                    </tr>
            ";
            while($row = mysqli_fetch_array($result)){
                echo "
                    <tr>
                        <td>{$row['mahang']}</td>
                        <td>{$row['tenhang']}</td>
                        <td>{$row['mansx']}</td>
                        <td>{$row['namsx']}</td>
                        <td>{$row['gia']}</td>
                    </tr>
                ";
            }
            echo "</table><br>";
            echo "Danh sách gồm có <b>$tong</b> mặt hàng, trong đó:<br>";

            // Thống kê số lượng từng nhà sản xuất như Hình 7.4
            $tk = mysqli_query($conn, "select nhasanxuat.tennsx, count(hanghoa.mahang) as sl from hanghoa, nhasanxuat where hanghoa.mansx = nhasanxuat.mansx group by nhasanxuat.tennsx");
            while($r = mysqli_fetch_array($tk)){
                echo "Nhà sản xuất <b>{$r['tennsx']}</b> có: <b>{$r['sl']}</b><br>";
            }
        }
        else if($bang == "khachhang"){
            $result = mysqli_query($conn, "select * from khachhang");
            echo "<h3>DANH SÁCH KHÁCH HÀNG</h3>";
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
        }
        else if($bang == "nhasanxuat"){
            $result = mysqli_query($conn, "select * from nhasanxuat");
            echo "<h3>DANH SÁCH NHÀ SẢN XUẤT</h3>";
            echo "
                <table border='1'>
                    <tr>
                        <th>Mã NSX</th>
                        <th>Tên nhà sản xuất</th>
                        <th>Quốc gia</th>
                    </tr>
            ";
            while($row = mysqli_fetch_array($result)){
                echo "
                    <tr>
                        <td>{$row['mansx']}</td>
                        <td>{$row['tennsx']}</td>
                        <td>{$row['quocgia']}</td>
                    </tr>
                ";
            }
            echo "</table>";
        }
        else if($bang == "hoadon"){
            $result = mysqli_query($conn, "select * from hoadon");
            echo "<h3>DANH SÁCH HÓA ĐƠN</h3>";
            echo "
                <table border='1'>
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Mã KH</th>
                        <th>Mã hàng</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
            ";
            while($row = mysqli_fetch_array($result)){
                echo "
                    <tr>
                        <td>{$row['mahd']}</td>
                        <td>{$row['makh']}</td>
                        <td>{$row['mahang']}</td>
                        <td>{$row['soluong']}</td>
                        <td>{$row['thanhtien']}</td>
                    </tr>
                ";
            }
            echo "</table>";
        }
    }
?>