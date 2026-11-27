<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách dữ liệu</title>
</head>
<body>
    <?php
        $servername = "localhost";
        $database = "quanlybanhang";
        $username = "root";
        $password = "";

        $conn = mysqli_connect($servername, $username, $password, $database);
        if(!$conn){
            echo "kết nối không thành công";

        }
        if($_SERVER["REQUEST_METHOD"]== "POST"){
            $bang = $_POST['bang'];
            
            //chọn hàng hóa
            if($bang == "hanghoa"){
                echo "<h3>DANH SÁCH HÀNG HÓA </h3>";
                $sql = "select * from hanghoa";
                $kq = mysqli_query($conn, $sql);
                $tong = mysqli_num_rows($kq);

                echo "<table border = '1'>
                    <tr>
                        <th>Mã hàng</th>
                        <th>Tên hàng</th>
                        <th>mansx</th>
                        <th>namsx</th>
                        <th>gia</th>
                    </tr> ";

                while($row = mysqli_fetch_array($kq)){
                    echo "<tr>
                        <td>{$row['mahang']}</td>
                        <td>{$row['tenhang']}</td>
                        <td>{$row['mansx']}</td>
                        <td>{$row['namsx']}</td>
                        <td>{$row['gia']}</td>
                        </tr> ";    
                }
                echo "</table><br>";
                echo "Danh sách gồm có <b>$tong</b> mặt hàng.";
            }
            // khách hàng

            if($bang == "khachhang"){
                echo "<h3>DANH SÁCH KHÁCH HÀNG </h3>";
                $sql = "select * from khachhang";
                $kq = mysqli_query($conn, $sql);
                $tong = mysqli_num_rows($kq);

                echo "<table border = '1'>
                    <tr>
                        <th>makh</th>
                        <th>tenkh</th>
                        <th>năm sinh</th>
                        <th>điện thoại</th>
                        <th>địa chỉ</th>
                    </tr> ";

                while($row = mysqli_fetch_array($kq)){
                    echo "<tr>
                        <td>{$row['makh']}</td>
                        <td>{$row['tenkh']}</td>
                        <td>{$row['namsinh']}</td>
                        <td>{$row['dienthoai']}</td>
                        <td>{$row['diachi']}</td>
                        </tr> ";    
                }
                echo "</table><br>";
                echo "Danh sách gồm có <b>$tong</b> khách hàng.";
            }

            // Nhà sản xuất

            if($bang == "nhasanxuat"){
                echo "<h3>DANH SÁCH KHÁCH HÀNG </h3>";
                $sql = "select * from nhasanxuat";
                $kq = mysqli_query($conn, $sql);
                $tong = mysqli_num_rows($kq);

                echo "<table border = '1'>
                    <tr>
                        <th>mansx</th>
                        <th>tennsx</th>
                        <th>quogia</th>
                        
                    </tr> ";

                while($row = mysqli_fetch_array($kq)){
                    echo "<tr>
                        <td>{$row['mansx']}</td>
                        <td>{$row['tennsx']}</td>
                        <td>{$row['quocgia']}</td>
                        
                        </tr> ";    
                }
                echo "</table><br>";
                echo "Danh sách gồm có <b>$tong</b> nhà sản xuất.";
            }

            // Hóa đơn

            if($bang == "hoadon"){
                echo "<h3>DANH SÁCH HÓA ĐƠN </h3>";
                $sql = "select * from hoadon";
                $kq = mysqli_query($conn, $sql);
                $tong = mysqli_num_rows($kq);

                echo "<table border = '1'>
                    <tr>
                        <th>mahd</th>
                        <th>makh</th>
                        <th>mahang</th>
                        <th>soluong</th>
                        <th>thanhtien</th>
                    </tr> ";

                while($row = mysqli_fetch_array($kq)){
                    echo "<tr>
                        <td>{$row['mahd']}</td>
                        <td>{$row['makh']}</td>
                        <td>{$row['mahang']}</td>
                        <td>{$row['soluong']}</td>
                        <td>{$row['thanhtien']}</td>
                        </tr> ";    
                }
                echo "</table><br>";
                echo "Danh sách gồm có <b>$tong</b> hóa đơn.";
            }


            

        }
    ?>
</body>
</html>