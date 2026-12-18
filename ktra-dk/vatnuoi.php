<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta ngay_taoe="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background-color: antiquewhite;
            padding: 10px;
        }

        td {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .capnhat {
            background-color: green;
        }

        .xoa {
            background-color: gray;
        }

        img {
            width: 50px;
            height: 70px;
        }
    </style>
</head>

<body>
    <a style="color: black;" href="index.php?page_layout=themvatnuoi">Thêm vật nuôi</a>
    <?php
    include 'connect.php';

    $sql = "SELECT vat_nuoi.*, giong_vat_nuoi.ten_giong AS giong FROM vat_nuoi
            JOIN giong ON vat_nuoi.id = giong.vat_nuoi_id
            JOIN giong_vat_nuoi ON giong_vat_nuoi.id = giong.giong_vat_nuoi_id";
            
    $result = mysqli_query($conn, $sql);

    
    ?>


    <table>
        <tr>
            <th>ID</th>
            <th>Tên vật nuôi</th>
            <th>Giống vật nuôi</th>
            <th>Tình trạng</th>
            <th>Ngày tạo</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ten'] ?></td>
                <td><?php echo $row['giong'] ?></td>
                <td><?php echo $row['tinh_trang'] ?></td>
                <td><?php echo $row['ngay_tao'] ?></td>
                
                <td>
                    <a href="index.php?page_layout=capnhatvatnuoi&id=<?php echo $row['id']?>" class="capnhat" >Cập nhật</a>
                    <a href="xoavatnuoi.php?id=<?php echo $row['id']?>" class="xoa">Xoá</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>