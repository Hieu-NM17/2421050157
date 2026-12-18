<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    </style>
</head>

<body>
    <a style="color: black;" href="index.php?page_layout=themgiong">Thêm giống</a>
    <?php
    include 'connect.php';

    $sql = "SELECT * FROM giong_vat_nuoi";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên giống</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ten_giong'] ?></td>
                <td>
                    <a href="index.php?page_layout=capnhatgiongvatnuoi&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
                    <a href="xoagiongvatnuoi.php?id=<?php echo $row['id'] ?>" class="xoa">Xoá</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>

</html>
