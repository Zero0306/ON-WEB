<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     $servername = "localhost";
        $database = "quanlybanhang";
        $username = "root";
        $password = "";

        $conn = mysqli_connect($servername, $username,
        $password, $database);
        if(!$conn){
            echo "kết nối k thành công";
        }
        else 
            echo "kết nối thành công";
      

                
            
        
?>
</body>
</html>