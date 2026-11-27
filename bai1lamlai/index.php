<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý bán hàng - ĐH Bạc Liêu</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <?php
        $servername = "localhost";
        $database = "quanlybanhang";
        $username = "root";
        $password = "";

        $conn = mysqli_connect($servername, $username, $password, $database);
        if(!$conn){
            echo "knoi thất bại";
        }
    ?>

    <table border="1" class="khung-chinh">
      <!-- HEADER -->
      <tr>
        <td colspan="2" class="header">
          <h2>TRƯỜNG ĐẠI HỌC BẠC LIÊU</h2>
          <h3>HỆ THỐNG QUẢN LÝ BÁN HÀNG</h3>
        </td>
      </tr>

      <!-- THÂN TRANG -->
      <tr>
        <!-- MENU TRÁI -->
        <td class="menu-trai">
          <div class="noi-dung-menu">
            <a href="index.php" class="btn-home">
              <b>Trang chủ</b>
            </a>
            <br />

            <b>Quản lý hàng hóa</b>
            <ul>
              <li><a href="index.php?page=hanghoa&act=them">Thêm hàng hóa</a></li>
              <li><a href="index.php?page=hanghoa&act=lietke">Liệt kê dữ liệu</a></li>
            </ul>

            <b>Quản lý khách hàng</b>
            <ul>
              <li><a href="index.php?page=khachhang&act=sua">Cập nhật khách hàng</a></li>
              <li><a href="index.php?page=khachhang&act=xoa">Xóa khách hàng</a></li>
            </ul>

            <b>Quản lý hóa đơn</b>
            <ul>
              <li><a href="index.php?page=hoadon&act=them">Thêm hóa đơn</a></li>
              <li><a href="index.php?page=hoadon&act=tim">Tìm kiếm hóa đơn</a></li>
            </ul>
          </div>
        </td>

        <!-- NỘI DUNG CHÍNH BÊN PHẢI -->
        <td class="noi-dung-phai">
          <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            switch ($page) {
                case 'hanghoa':
                    include "hanghoa.php";
                    break;
                case 'khachhang':
                    include "khachhang.php";
                    break;
                case 'hoadon':
                    include "hoadon.php";
                    break;
                default:
                    echo "
                        <h3>BÀI TẬP THỰC HÀNH SỐ 1 - CHƯƠNG 7</h3>
                        <p><b>Cơ sở dữ liệu:</b> quanlybanhang</p>
                        <p><b>Các chức năng chính:</b></p>
                        <ul>
                            <li>Thêm mới và liệt kê dữ liệu (Hàng hóa, Khách hàng, Nhà sản xuất, Hóa đơn) kèm thống kê số lượng mặt hàng theo hãng.</li>
                            <li>Cập nhật thông tin và xóa hồ sơ khách hàng.</li>
                            <li>Lập hóa đơn mới và tìm kiếm thông tin khách hàng đã mua hàng.</li>
                        </ul>
                    ";
                    break;
            }
          ?>
        </td>
      </tr>

      <!-- FOOTER -->
      <tr>
        <td colspan="2" class="footer">
          <b>TRƯỜNG ĐẠI HỌC BẠC LIÊU</b><br />
          Khoa Kỹ thuật và Công nghệ - Bài giảng Thiết kế và Lập trình Web<br />
          Địa chỉ: Số 178 đường Võ Thị Sáu, P. 8, TP. Bạc Liêu, Tỉnh Bạc Liêu
        </td>
      </tr>
    </table>
  </body>
</html>