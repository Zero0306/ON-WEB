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

        $makh = "";
        $tenkh = "";
        $namsinh = "";
        $dienthoai = "";
        $diachi = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            
            if(isset($_POST["makh"])){
                $makh = $_POST['makh'];
            }
            if(isset($_POST["tenkh"])){
                $tenkh = $_POST['tenkh'];
            }
            if(isset($_POST["namsinh"])){
                $namsinh = $_POST['namsinh'];
            }
            if(isset($_POST["dienthoai"])){
                $dienthoai = $_POST['dienthoai'];
            }
            if(isset($_POST["diachi"])){
                $diachi = $_POST['diachi'];
            }

            $sql = "UPDATE khachhang 
            set tenkh = '$tenkh', namsinh = '$namsinh',
            dienthoai = '$dienthoai', diachi = '$diachi'
            where makh = '$makh' ";


            mysqli_query($conn, $sql);
                
                    if(mysqli_query($conn, $sql)){
                    echo "cập nhật thành công";
                } else {
                    echo "ko cập nhật đc data";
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