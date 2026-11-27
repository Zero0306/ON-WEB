<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ví dụ 1</title>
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
            echo "kết nối thành công <br>";
        }

        $mahang = "";
        $tenhang = "";
        $mansx = "";
        $namsx = "";
        $gia = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            
            if(isset($_POST["mahang"])){
                $mahang = $_POST['mahang'];
            }
            if(isset($_POST["tenhang"])){
                $tenhang = $_POST['tenhang'];
            }
            if(isset($_POST["mansx"])){
                $mansx = $_POST['mansx'];
            }
            if(isset($_POST["namsx"])){
                $namsx = $_POST['namsx'];
            }
            if(isset($_POST["gia"])){
                $gia = $_POST['gia'];
            }

            $sql = "INSERT INTO hanghoa (mahang, tenhang, mansx, namsx, gia)
                    VALUES ('$mahang', '$tenhang', '$mansx', '$namsx', '$gia')";

            
                mysqli_query($conn, $sql);
                
                    if(mysqli_affected_rows($conn) > 0){
                    echo "thêm hàng hóa thành công";
                } else {
                    echo "thêm hàng hóa thất bại";
                }
                
            
        }


        $sql = "select * from khachhang";
        if($result = mysqli_query($conn, $sql)){
            if(mysqli_num_rows($result) > 0){
                echo "<table border = '1'> ";
                echo " <tr> 
                <th>makh</th>
                <th>tenkh</th>
                <th>namsinh</th>
                <th>dienthoai</th>
                <th>diachi</th>
                </tr> ";

                while($row = mysqli_fetch_array($result)){
                    echo "<tr>";
                    echo "<td>" .$row['makh'] . "</td>";
                    echo "<td>" .$row['tenkh'] . "</td>";
                    echo "<td>" .$row['namsinh'] . "</td>";
                    echo "<td>" .$row['dienthoai'] . "</td>";
                    echo "<td>" .$row['diachi'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                mysqli_free_result($result);
            }
        }
        mysqli_close($conn);
        
    ?>
</body>
</html>