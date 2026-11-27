<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>câu 3</title>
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

        $mahd = "";
        $makh = "";
        $mahang = "";
        $soluong = "";
        $thanhtien = "";

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            
            if(isset($_POST["mahd"])){
                $mahd = $_POST['mahd'];
            }
            if(isset($_POST["makh"])){
                $makh = $_POST['makh'];
            }
            if(isset($_POST["mahang"])){
                $mahang = $_POST['mahang'];
            }
            if(isset($_POST["soluong"])){
                $soluong = $_POST['soluong'];
            }
            if(isset($_POST["thanhtien"])){
                $thanhtien = $_POST['thanhtien'];
            }

            $sql = "INSERT INTO hoadon (mahd, makh, mahang, soluong, thanhtien)
                    VALUES ('$mahd', '$makh', '$mahang', '$soluong', '$thanhtien')";

            
                mysqli_query($conn, $sql);
               
                    if(mysqli_affected_rows($conn) > 0){
                    echo "thêm hóa đơn thành công";
                } else {
                    echo "thêm hóa đơn thất bại";
                }
               
            
        }


        $sql = "select * from hoadon";
        if($result = mysqli_query($conn, $sql)){
            if(mysqli_num_rows($result) > 0){
                echo "<table border = '1'> ";
                echo " <tr> 
                <th>mahd</th>
                <th>makh</th>
                <th>mahang</th>
                <th>soluong</th>
                <th>thanhtien</th>
                </tr> ";

                while($row = mysqli_fetch_array($result)){
                    echo "<tr>";
                    echo "<td>" .$row['mahd'] . "</td>";
                    echo "<td>" .$row['makh'] . "</td>";
                    echo "<td>" .$row['mahang'] . "</td>";
                    echo "<td>" .$row['soluong'] . "</td>";
                    echo "<td>" .$row['thanhtien'] . "</td>";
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