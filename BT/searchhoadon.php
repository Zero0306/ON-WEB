<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu 6</title>
</head>
<body>
    <h1>kết nối csdl</h1>
    <?php
        $servername = "localhost";
        $database = "quanlybanhang";
        $username = "root";
        $password = "";
        
        $conn = mysqli_connect($servername, $username, $password, $database);
        if(!$conn){
            echo "kết nối k thành công <br>";
        }
        else {
            echo "kết nối thành công <br><br>";
        }

        $tukhoa = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["tukhoa"])){
                $tukhoa = $_POST['tukhoa'];
            }

            // Tìm kiếm gần đúng (LIKE) theo mã khách hàng hoặc tên khách hàng
            $sql = "SELECT * FROM khachhang WHERE makh LIKE '%$tukhoa%' OR tenkh LIKE '%$tukhoa%'";
            
            if($result = mysqli_query($conn, $sql)){
                if(mysqli_num_rows($result) > 0){
                    echo "Tìm thấy " . mysqli_num_rows($result) . " khách hàng:<br><br>";
                    echo "<table border='1'>";
                    echo "<tr> 
                            <th>makh</th>
                            <th>tenkh</th>
                            <th>namsinh</th>
                            <th>dienthoai</th>
                            <th>diachi</th>
                          </tr>";

                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                        echo "<td>" . $row['makh'] . "</td>";
                        echo "<td>" . $row['tenkh'] . "</td>";
                        echo "<td>" . $row['namsinh'] . "</td>";
                        echo "<td>" . $row['dienthoai'] . "</td>";
                        echo "<td>" . $row['diachi'] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                    mysqli_free_result($result);
                } else {
                    echo "Không tìm thấy khách hàng nào khớp với từ khóa '$tukhoa'!";
                }
            }
        }
        mysqli_close($conn);
    ?>
</body>
</html>