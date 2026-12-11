<?php
    if(isset($_POST['tenTheLoai'])){
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)){
                $sql = "INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('$tenTheLoai')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=theloai");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            width: 90%;
            margin: auto;
        }
    </style>
</head>
<body>
    <h1>Thêm mới phim</h1>
    <form action="index.php?trang=themmoiphim" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenTheLoai" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="number">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" type="number">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                 <?php
                    $sqlTheLoai = "select * from the_loai";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Đạo diễn</p>
            <select name="daoDien" id="">
                 <?php
                    $sqlDaoDien = "select * from dao_dien";
                    $ketQuaDaoDien= mysqli_query($conn, $sqlDaoDien);
                    while($row = mysqli_fetch_assoc($ketQuaDaoDien)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_dao_dien'] ?></option>
                <?php } ?>
            </select>
        </div>
      
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>