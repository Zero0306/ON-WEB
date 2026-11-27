<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý nhân sự - ĐH Bạc Liêu</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <?php
        $servername = "localhost";
        $database = "quanlynhansu"; 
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
          <h3>HỆ THỐNG QUẢN LÝ NHÂN SỰ</h3>
        </td>
      </tr>

      <!-- THÂN TRANG -->
      <tr>
        <!-- MENU TRÁI -->
        <td class="menu-trai">
          <a href="index.php" class="btn-home"><b>Trang chủ</b></a><br />

          <b>Đơn vị trực thuộc</b>
          <ul>
            <li><a href="index.php?page=donvi&madv=KTCN">Khoa KT & CN</a></li>
            <li><a href="index.php?page=donvi&madv=SP">Khoa Sư phạm</a></li>
            <li><a href="index.php?page=donvi&madv=NNTS">Khoa NN&TS</a></li>
            <li><a href="index.php?page=donvi&madv=KTL">Khoa Kinh tế & Luật</a></li>
          </ul>

          <b>Hồ sơ nhân viên</b>
          <ul>
            <li><a href="index.php?page=donvi">Danh sách</a></li>
            <li><a href="index.php?page=hoso&act=tim">Xem hồ sơ</a></li>
            <li><a href="index.php?page=hoso&act=them">Thêm hồ sơ</a></li>
            <li><a href="index.php?page=hoso&act=sua">Sửa hồ sơ</a></li>
            <li><a href="index.php?page=hoso&act=xoa">Xóa hồ sơ</a></li>
            <li><a href="index.php?page=hoso&act=tim">Tìm hồ sơ</a></li>
          </ul>

          <b>Quản lý tiền lương</b>
          <ul>
            <li><a href="index.php?page=luong&act=bangluong">Bảng lương</a></li>
            <li><a href="index.php?page=luong&act=capnhat">Cập nhật hồ sơ</a></li>
            <li><a href="index.php?page=luong&act=tim">Tìm kiếm</a></li>
            <li><a href="index.php?page=luong&act=tinhluong">Tính lương</a></li>
            <li><a href="index.php?page=luong&act=tinhthuong">Tính thưởng</a></li>
          </ul>
        </td>

        <!-- NỘI DUNG CHÍNH BÊN PHẢI -->
        <td class="noi-dung-phai">
          <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            switch ($page) {
                case 'donvi':
                    include "donvi.php";
                    break;
                case 'hoso':
                    include "hoso.php";
                    break;
                case 'luong':
                    include "tienluong.php";
                    break;
                default:
                    echo "<h3>GIỚI THIỆU TRƯỜNG ĐẠI HỌC BẠC LIÊU</h3>";
                    echo "<p><b>Tên tiếng Anh:</b> BAC LIEU UNIVERSITY</p>";
                    echo "<p><b>Tên viết tắt:</b> Tiếng Việt ĐHBL - Tiếng Anh BLU</p>";
                    echo "<p>Trường ĐHBL là trường đại học công lập, đào tạo đa ngành, đa hệ, được thành lập theo Quyết định số 1558/QĐ-TTg ngày 24/11/2006 của Thủ tướng Chính phủ.</p>";
                    break;
            }
          ?>
        </td>
      </tr>

      <!-- FOOTER -->
      <tr>
        <td colspan="2" class="footer">
          <b>TRƯỜNG ĐẠI HỌC BẠC LIÊU</b><br />
          Chất lượng - Sáng tạo - Trách nhiệm - Hội nhập<br />
          Điện thoại: 02913822653 | Email: mail@blu.edu.vn<br />
          Địa chỉ: Số 178 đường Võ Thị Sáu, P. 8, TP. Bạc Liêu, Tỉnh Bạc Liêu
        </td>
      </tr>
    </table>
  </body>
</html>